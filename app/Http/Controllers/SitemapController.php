<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use App\Models\Animal;
use App\Models\Jungle;
use App\Models\Park;
use App\Models\City;

class SitemapController extends Controller
{
    public function index()
    {
        return response()
            ->view('sitemap.index')
            ->header('Content-Type', 'text/xml');
    }

    public function blog()
    {
        $articles = Cache::remember('sitemap_blog', now()->addDay(), function () {

            $articles = [];

            $response = Http::get(
                'https://cmshompimplay.com/api/v1/articles?per_page=20&page=1'
            );

            $data = $response->json();

            $articles = $data['data'] ?? [];

            $lastPage = $data['meta']['last_page'] ?? 1;

            for ($page = 2; $page <= $lastPage; $page++) {

                $response = Http::get(
                    "https://cmshompimplay.com/api/v1/articles?per_page=20&page={$page}"
                );

                $pageData = $response->json();

                $articles = array_merge($articles, $pageData['data'] ?? []);
            }

            return $articles;
        });

        return response()
            ->view('sitemap.blog', compact('articles'))
            ->header('Content-Type', 'text/xml');
    }

    public function animal()
    {
        $animals = Cache::remember('sitemap_farm', now()->addDay(), function () {
            return Animal::where('status_animal', '!=', 0)
                ->get(['animal_code', 'updated_at']);
        });

        return response()
            ->view('sitemap.farm', compact('animals'))
            ->header('Content-Type', 'text/xml');
    }

    public function jungle()
    {
        $jungles = Cache::remember('sitemap_jungle', now()->addDay(), function () {
            return Jungle::where('status_jungle', '!=', 0)
                ->get(['jungle_code', 'updated_at']);
        });

        return response()
            ->view('sitemap.jungle', compact('jungles'))
            ->header('Content-Type', 'text/xml');
    }

    public function park()
    {
        $parks = Cache::remember('sitemap_park', now()->addDay(), function () {
            return Park::where('status_park', '!=', 0)
                ->get(['park_code', 'updated_at']);
        });

        return response()
            ->view('sitemap.park', compact('parks'))
            ->header('Content-Type', 'text/xml');
    }

    public function city()
    {
        $cities = Cache::remember('sitemap_city', now()->addDay(), function () {
            return City::where('status_city', '!=', 0)
                ->get(['city_code', 'updated_at']);
        });

        return response()
            ->view('sitemap.city', compact('cities'))
            ->header('Content-Type', 'text/xml');
    }

    public function general()
    {
        return response()
            ->view('sitemap.general')
            ->header('Content-Type', 'text/xml');
    }

    public function product()
    {
        return response()
            ->view('sitemap.product')
            ->header('Content-Type', 'text/xml');
    }
}