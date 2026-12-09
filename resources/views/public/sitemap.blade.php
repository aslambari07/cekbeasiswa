<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ route('home') }}</loc></url>
    <url><loc>{{ route('scholarships.catalog') }}</loc></url>
    <url><loc>{{ route('public.guide') }}</loc></url>
    <url><loc>{{ route('public.about') }}</loc></url>
    <url><loc>{{ route('public.faq') }}</loc></url>
    @foreach ($categories as $category)
        <url><loc>{{ route('scholarships.category', $category->slug) }}</loc></url>
    @endforeach
    @foreach ($scholarships as $scholarship)
        <url><loc>{{ route('scholarships.show', $scholarship->slug) }}</loc><lastmod>{{ $scholarship->updated_at->toAtomString() }}</lastmod></url>
    @endforeach
</urlset>
