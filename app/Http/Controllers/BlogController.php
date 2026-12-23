<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class BlogController extends Controller
{
    private function checkCategoryExists($slug)
    {
        $categories = ['brand', 'parenting', 'promo', 'event'];

        return in_array($slug, $categories);
    }

    public function resolve_blog(Request $request, $slug)
    {
        // cek apakah slug adalah kategori
        if ($this->checkCategoryExists($slug)) {
            return $this->index_blog($request, $slug);
        }

        // jika bukan kategori maka tampilkan detail artikel
        return $this->detail_blog($slug);
    }
    
    public function index_blog(Request $request, $category = 'semua')
    {
        $category = $category ?? 'semua';
        $search = $request->get('search', null);
        $perPage = 8;
        $page = max(1, (int) $request->get('page', 1));

        /*
        |--------------------------------------------------------------------------
        | HERO + LATEST
        |--------------------------------------------------------------------------
        */
        $responses = Http::pool(fn ($pool) => [

            // ARTICLES / SEARCH
            $pool->get(
            $search
                ? 'https://cms.hompimplay.id/api/v1/articles/search'
                : 'https://cms.hompimplay.id/api/v1/articles',
            array_filter([
                'per_page' => 1000,
                'page' => 1,
                'category' => $category !== 'semua' ? $category : null,
                'q' => $search,
            ])
        ),

            // LATEST
            $pool->get('https://cms.hompimplay.id/api/v1/articles/latest', [
                'limit' => 5
            ])

        ]);

        $articlesResponse = $responses[0];
        $latestResponse = $responses[1];

        if (!$articlesResponse->successful() || !$latestResponse->successful()) {
            abort(500, 'Gagal mengambil data');
        }

        $articlesData = $articlesResponse->json();
        $latestData = $latestResponse->json();

        /*
        |--------------------------------------------------------------------------
        | HERO
        |--------------------------------------------------------------------------
        */
        $latestCollection = collect($latestData['data']);

        $featuredRaw = $latestCollection->first();

        $featured = $featuredRaw ? (object)[
            'title' => $featuredRaw['title'],
            'slug' => $featuredRaw['slug'],
            'excerpt' => strip_tags($featuredRaw['excerpt']),
            'image' => $featuredRaw['featured_image'],
            'date' => Carbon::parse($featuredRaw['published_at'])->format('d M Y'),
            'author' => $featuredRaw['author']['name'] ?? 'Unknown',
        ] : null;

        $heroSlugs = $latestCollection->pluck('slug')->toArray();

        $latestArticles = $latestCollection->skip(1)->values()->map(function ($item) {
            return (object)[
                'title' => $item['title'],
                'slug' => $item['slug'],
                'excerpt' => strip_tags($item['excerpt']),
                'image' => $item['featured_image'],
                'date' => Carbon::parse($item['published_at'])->format('d M Y'),
            ];
        });

        /*
        |--------------------------------------------------------------------------
        | GRID ARTICLES
        |--------------------------------------------------------------------------
        */
        $collection = collect($articlesData['data']);

        if (!$search) {
            $collection = $collection
                ->reject(fn ($item) => in_array($item['slug'], $heroSlugs))
                ->values();
        }

        $collection = $collection->map(function ($item) {
            return (object)[
                'title' => $item['title'],
                'slug' => $item['slug'],
                'category' => $item['category']['slug'] ?? '',
                'excerpt' => strip_tags($item['excerpt']),
                'image' => $item['featured_image'],
                'date' => Carbon::parse($item['published_at'])->format('d M Y'),
                'author' => $item['author']['name'] ?? 'Unknown',
            ];
        });

        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */
        $total = $collection->count();

        $offset = ($page - 1) * $perPage;

        $articles = $collection
            ->slice($offset, $perPage)
            ->values();

        $meta = [
            'current_page' => $page,
            'last_page' => (int) ceil($total / $perPage),
            'total' => $total,
            'per_page' => $perPage,
        ];

        /*
        |--------------------------------------------------------------------------
        | OPTIONAL UX IMPROVEMENT (SEARCH MODE)
        |--------------------------------------------------------------------------
        */
        if ($search) {
            $featured = null;
            $latestArticles = collect();
        }

        $baseUrl = url('/blog');

        if ($category !== 'semua') {
            $baseUrl .= '/' . $category;
        }

        $canonicalUrl = $baseUrl;

        if ($page > 1) {
            $canonicalUrl .= '?page=' . $page;
        }

        return view('blog.index_blog', compact(
            'articles',
            'featured',
            'latestArticles',
            'meta',
            'category',
            'search',
            'canonicalUrl',
            'baseUrl'
        ));
    }

    public function detail_blog($slug)
    {
        if($slug == "study-tour-sd"){
            $slug = "study-tour";
        }
        
        $response = Http::get("https://cms.hompimplay.id/api/v1/articles/$slug");
        
        if ($response->failed()) {
            abort(404);
        }

        $article = $response->json()['data'];
        // dd($article); exit;
        
        // Related articles
        $relatedResponse = Http::get("https://cms.hompimplay.id/api/v1/articles/$slug/related?limit=4");

        $relatedArticles = $relatedResponse->ok()
            ? $relatedResponse->json()['data']
            : [];

        return view('blog.detail_blog', compact('article', 'relatedArticles'));
    }
}