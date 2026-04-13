<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $lastmod = now()->toDateString();
        $named = [
            'home',
            'art-city',
            'about',
            'blog.index',
            'artists.index',
            'gallery',
            'program',
            'festival-map',
            'work-with-us.create',
        ];
        $urls = [];
        foreach ($named as $name) {
            $urls[] = ['loc' => route($name), 'lastmod' => $lastmod];
        }
        foreach (['welcome-to-the-festival', 'artist-spotlight', 'program-preview'] as $slug) {
            $urls[] = ['loc' => route('blog.show', $slug), 'lastmod' => $lastmod];
        }

        $xml = view('public.sitemap-xml', ['urls' => $urls]);

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
