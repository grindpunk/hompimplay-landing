<?= '<?xml version="1.0" encoding="UTF-8"?>' ?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

@foreach($parks as $park)
    <url>
        <loc>
            https://www.hompimplay.id/park/{{ $park->park_code }}
        </loc>

        <lastmod>
            {{ \Carbon\Carbon::parse($park->updated_at)->toAtomString() }}
        </lastmod>

        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
@endforeach

</urlset>