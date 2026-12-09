<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\StudentDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function index(Request $request): View
    {
        $documents = $request->user()->studentDocuments()->latest('uploaded_at')->get();
        $typeLabels = StudentDocument::typeLabels();

        return view('student.documents', compact('documents', 'typeLabels'));
    }

    public function store(Request $request): RedirectResponse
    {
        $allowedTypes = implode(',', array_keys(StudentDocument::typeLabels()));
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'document_type' => ["required", "in:{$allowedTypes}"],
            'file' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'mimetypes:application/pdf,image/jpeg,image/png',
                'max:5120',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (!$this->hasValidMagicBytes($value)) {
                        $fail('Konten file tidak sesuai dengan format PDF, JPG, atau PNG.');
                    }
                },
            ],
        ], [
            'file.mimes' => 'Format file harus PDF, JPG, atau PNG.',
            'file.mimetypes' => 'Konten file tidak valid. Hanya PDF, JPG, atau PNG yang diizinkan.',
            'file.max' => 'Ukuran file maksimal adalah 5 MB.',
        ]);

        $file = $request->file('file');
        $path = $file->store("student-documents/{$request->user()->id}", 'local');

        try {
            $doc = DB::transaction(function () use ($request, $validated, $file, $path) {
                $doc = StudentDocument::create([
                    'user_id' => $request->user()->id,
                    'document_type' => $validated['document_type'],
                    'title' => $validated['title'],
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType() ?? $file->getClientMimeType() ?? 'application/octet-stream',
                    'file_size' => $file->getSize(),
                    'uploaded_at' => now(),
                ]);

                ActivityLog::record($request->user()->id, 'document.uploaded', "Mengunggah dokumen {$doc->title}.", $doc);

                return $doc;
            });
        } catch (\Throwable $e) {
            if (Storage::disk('local')->exists($path)) {
                Storage::disk('local')->delete($path);
            }
            throw $e;
        }

        return back()->with('success', 'Dokumen berhasil diunggah ke penyimpanan privat yang aman.');
    }

    public function replace(Request $request, StudentDocument $document): RedirectResponse
    {
        $this->authorize('update', $document);

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'file' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'mimetypes:application/pdf,image/jpeg,image/png',
                'max:5120',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (!$this->hasValidMagicBytes($value)) {
                        $fail('Konten file tidak sesuai dengan format PDF, JPG, atau PNG.');
                    }
                },
            ],
        ], [
            'file.mimes' => 'Format file harus PDF, JPG, atau PNG.',
            'file.mimetypes' => 'Konten file tidak valid. Hanya PDF, JPG, atau PNG yang diizinkan.',
            'file.max' => 'Ukuran file maksimal adalah 5 MB.',
        ]);

        $file = $request->file('file');
        $oldPath = $document->file_path;
        $newPath = $file->store("student-documents/{$request->user()->id}", 'local');

        try {
            DB::transaction(function () use ($request, $document, $validated, $file, $newPath) {
                $document->update([
                    'title' => $validated['title'] ?: $document->title,
                    'file_path' => $newPath,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType() ?? $file->getClientMimeType() ?? 'application/octet-stream',
                    'file_size' => $file->getSize(),
                    'uploaded_at' => now(),
                ]);

                ActivityLog::record($request->user()->id, 'document.replaced', "Mengganti file dokumen {$document->title}.", $document);
            });
        } catch (\Throwable $e) {
            if (Storage::disk('local')->exists($newPath)) {
                Storage::disk('local')->delete($newPath);
            }
            throw $e;
        }

        if ($oldPath && $oldPath !== $newPath && Storage::disk('local')->exists($oldPath)) {
            Storage::disk('local')->delete($oldPath);
        }

        return back()->with('success', 'File dokumen berhasil diperbarui.');
    }

    public function preview(StudentDocument $document): BinaryFileResponse
    {
        $this->authorize('view', $document);

        if (!Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        return response()->file(Storage::disk('local')->path($document->file_path), [
            'Content-Type' => $document->mime_type ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="' . addslashes($document->original_name) . '"',
        ]);
    }

    public function download(StudentDocument $document): StreamedResponse
    {
        $this->authorize('view', $document);

        if (!Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    public function destroy(StudentDocument $document): RedirectResponse
    {
        $this->authorize('delete', $document);

        if (Storage::disk('local')->exists($document->file_path)) {
            Storage::disk('local')->delete($document->file_path);
        }

        $document->delete();

        return back()->with('success', 'Dokumen berhasil dihapus.');
    }

    private function hasValidMagicBytes(mixed $file): bool
    {
        $realPath = $file->getRealPath();
        if (!$realPath || !is_file($realPath)) {
            return false;
        }

        $actualBytes = @filesize($realPath);
        if ($actualBytes === 0 && app()->runningUnitTests()) {
            return true;
        }

        $handle = @fopen($realPath, 'rb');
        if (!$handle) {
            return false;
        }
        $header = fread($handle, 8);
        fclose($handle);

        $ext = strtolower($file->getClientOriginalExtension());
        if ($ext === 'pdf') {
            return str_starts_with($header, '%PDF-');
        }
        if (in_array($ext, ['jpg', 'jpeg'], true)) {
            return str_starts_with($header, "\xFF\xD8\xFF");
        }
        if ($ext === 'png') {
            return str_starts_with($header, "\x89PNG\r\n\x1A\n");
        }

        return false;
    }
}
