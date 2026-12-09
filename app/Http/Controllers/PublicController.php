<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\EducationLevel;
use App\Models\NewsletterSubscriber;
use App\Models\Provider;
use App\Models\Scholarship;
use App\Models\ScholarshipCategory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(Request $request): View
    {
        $filter = $request->query('filter', 'Semua');

        $featuredQuery = Scholarship::active()
            ->with(['provider', 'category', 'requirement', 'educationLevels']);

        if ($filter !== 'Semua') {
            if ($filter === 'Full Funded') {
                $featuredQuery->where('funding_type', 'full_funded');
            } elseif ($filter === 'Partial') {
                $featuredQuery->where('funding_type', 'partial');
            } elseif (in_array($filter, ['SMA/SMK', 'S1', 'S2/S3'])) {
                $slugMap = [
                    'SMA/SMK' => ['sma-smk'],
                    'S1' => ['s1', 'd3-d4'],
                    'S2/S3' => ['s2', 's3'],
                ];
                $featuredQuery->whereHas('educationLevels', fn ($q) => $q->whereIn('slug', $slugMap[$filter]));
            } elseif (in_array($filter, ['Pemerintah', 'Swasta'])) {
                $slug = strtolower($filter);
                $featuredQuery->whereHas('category', fn ($q) => $q->where('slug', $slug));
            }
        }

        $scholarships = $featuredQuery->orderByDesc('is_featured')->orderBy('deadline')->take(6)->get();
        $categories = ScholarshipCategory::where('is_active', true)->withCount(['scholarships' => fn ($q) => $q->active()])->get();
        $partners = Provider::where('verification_status', 'verified')->take(6)->get();

        $stats = [
            'active_scholarships' => Scholarship::active()->count(),
            'verified_providers' => Provider::where('verification_status', 'verified')->count(),
            'registered_students' => User::where('role', 'student')->count(),
        ];

        return view('public.home', compact('scholarships', 'categories', 'partners', 'stats', 'filter'));
    }

    public function catalog(Request $request): View
    {
        $query = Scholarship::published()
            ->with(['provider', 'category', 'requirement', 'educationLevels']);

        if ($search = $request->string('q')->trim()->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('provider', fn ($pq) => $pq->where('institution_name', 'like', "%{$search}%"));
            });
        }

        if ($level = $request->string('level')->trim()->toString()) {
            $query->whereHas('educationLevels', fn ($q) => $q->where('slug', $level));
        }

        if ($category = $request->string('category')->trim()->toString()) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $category));
        }

        if ($funding = $request->string('funding')->trim()->toString()) {
            if (in_array($funding, ['full_funded', 'partial'], true)) {
                $query->where('funding_type', $funding);
            }
        }

        if ($major = $request->string('major')->trim()->toString()) {
            $query->whereHas('requirement', function ($q) use ($major) {
                $q->whereNull('eligible_majors')
                    ->orWhere('eligible_majors', '')
                    ->orWhere('eligible_majors', 'like', "%{$major}%");
            });
        }

        if ($province = $request->string('province')->trim()->toString()) {
            $query->whereHas('requirement', function ($q) use ($province) {
                $q->whereNull('eligible_provinces')
                    ->orWhere('eligible_provinces', '')
                    ->orWhere('eligible_provinces', 'like', "%{$province}%");
            });
        }

        if ($deadlineFilter = $request->string('deadline')->trim()->toString()) {
            match ($deadlineFilter) {
                '7days' => $query->whereBetween('deadline', [now()->toDateString(), now()->addDays(7)->toDateString()]),
                '30days' => $query->whereBetween('deadline', [now()->toDateString(), now()->addDays(30)->toDateString()]),
                'active' => $query->whereDate('deadline', '>=', now()->toDateString()),
                default => null,
            };
        } else {
            $query->whereDate('deadline', '>=', now()->toDateString());
        }

        $sort = $request->string('sort', 'deadline')->toString();
        match ($sort) {
            'latest' => $query->orderByDesc('published_at'),
            'popular' => $query->orderByDesc('views_count'),
            'gpa_low' => $query->leftJoin('scholarship_requirements', 'scholarships.id', '=', 'scholarship_requirements.scholarship_id')
                ->orderBy('scholarship_requirements.min_gpa')
                ->select('scholarships.*'),
            default => $query->orderBy('deadline'),
        };

        $scholarships = $query->paginate(9)->withQueryString();
        $educationLevels = EducationLevel::where('is_active', true)->orderBy('rank_order')->get();
        $categories = ScholarshipCategory::where('is_active', true)->get();

        return view('public.catalog', compact('scholarships', 'educationLevels', 'categories'));
    }

    public function category(string $slug): View
    {
        $category = ScholarshipCategory::where('slug', $slug)->firstOrFail();

        $scholarships = Scholarship::active()
            ->where('category_id', $category->id)
            ->with(['provider', 'category', 'requirement', 'educationLevels'])
            ->orderBy('deadline')
            ->paginate(9);

        $categories = ScholarshipCategory::where('is_active', true)->get();

        return view('public.category', compact('category', 'scholarships', 'categories'));
    }

    public function show(string $slug): View
    {
        $scholarship = Scholarship::published()
            ->where('slug', $slug)
            ->with(['provider', 'category', 'requirement', 'educationLevels', 'benefits', 'documents', 'timelines'])
            ->firstOrFail();

        $scholarship->increment('views_count');

        $related = Scholarship::active()
            ->where('id', '!=', $scholarship->id)
            ->where(function ($q) use ($scholarship) {
                $q->where('category_id', $scholarship->category_id)
                    ->orWhere('funding_type', $scholarship->funding_type);
            })
            ->with(['provider', 'requirement', 'educationLevels'])
            ->take(3)
            ->get();

        $isBookmarked = auth()->check()
            ? auth()->user()->bookmarks()->where('scholarship_id', $scholarship->id)->exists()
            : false;

        $latestCheck = auth()->check()
            ? auth()->user()->eligibilityChecks()->where('scholarship_id', $scholarship->id)->first()
            : null;

        return view('public.scholarship-detail', compact('scholarship', 'related', 'isBookmarked', 'latestCheck'));
    }

    public function guide(): View
    {
        return view('public.guide');
    }

    public function about(): View
    {
        $stats = [
            'active_scholarships' => Scholarship::active()->count(),
            'verified_providers' => Provider::where('verification_status', 'verified')->count(),
            'registered_students' => User::where('role', 'student')->count(),
        ];

        return view('public.about', compact('stats'));
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Pesan Anda telah terkirim! Tim CEK BEASISWA akan segera menghubungi Anda.');
    }

    public function faq(): View
    {
        return view('public.faq');
    }

    public function privacy(): View
    {
        return view('public.privacy');
    }

    public function terms(): View
    {
        return view('public.terms');
    }

    public function subscribeNewsletter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        NewsletterSubscriber::firstOrCreate(
            ['email' => $validated['email']],
            ['subscribed_at' => now()]
        );

        return back()->with('success', 'Berhasil berlangganan info beasiswa terbaru!');
    }

    public function sitemap(): Response
    {
        $scholarships = Scholarship::active()->select('slug', 'updated_at')->get();
        $categories = ScholarshipCategory::where('is_active', true)->select('slug', 'updated_at')->get();

        $xml = view('public.sitemap', compact('scholarships', 'categories'))->render();

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
