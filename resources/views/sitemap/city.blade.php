<?= '<?xml version="1.0" encoding="UTF-8"?>' ?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

@foreach($cities as $city)
    <url>
        <loc>
            https://www.hompimplay.id/city/{{ $city->city_code }}
        </loc>

        <lastmod>
            {{ \Carbon\Carbon::parse($city->updated_at)->toAtomString() }}
        </lastmod>

        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
@endforeach

</urlset>