<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentDocument extends Model
{
    protected $fillable = [
        'user_id',
        'document_type',
        'title',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'uploaded_at',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'uploaded_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function typeLabels(): array
    {
        return [
            'ktp_identitas' => 'KTP / Kartu Pelajar / KTM',
            'transkrip' => 'Transkrip Nilai / Rapor',
            'sertifikat' => 'Sertifikat Prestasi / Bahasa',
            'cv' => 'Curriculum Vitae (CV)',
            'surat_rekomendasi' => 'Surat Rekomendasi',
            'esai' => 'Esai / Motivation Letter',
            'lainnya' => 'Dokumen Lainnya',
        ];
    }
}
