<?= '<?xml version="1.0" encoding="UTF-8"?>' ?>

<urlset
xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

    <url>
        <loc>https://hompimplay.id</loc>
    </url>

    <url>
        <loc>https://hompimplay.id/blog</loc>
    </url>

    @foreach($articles as $article)
        <url>
            <loc>
                https://hompimplay.id/blog/{{ $article['slug'] }}
            </loc>

            <lastmod>
                {{ \Carbon\Carbon::parse($article['published_at'])->toAtomString() }}
            </lastmod>

            <changefreq>weekly</changefreq>

            <priority>0.8</priority>
        </url>
    @endforeach

</urlset>