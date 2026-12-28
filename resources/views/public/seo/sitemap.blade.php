{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach($staticUrls as $url)
    <url>
        <loc>{{ $url }}</loc>
        <changefreq>daily</changefreq>
    </url>
@endforeach
@foreach($pages as $page)
    <url>
        <loc>{{ route('page.show', $page->slug) }}</loc>
        <lastmod>{{ $page->updated_at->toAtomString() }}</lastmod>
    </url>
@endforeach
@foreach($medicines as $med)
    <url>
        <loc>{{ route('medicines.show', $med->slug) }}</loc>
        <lastmod>{{ $med->updated_at->toAtomString() }}</lastmod>
    </url>
@endforeach
</urlset>
