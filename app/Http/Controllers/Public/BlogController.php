<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

class BlogController extends Controller
{
    public function index(): View
    {
        return view('public.blog.index');
    }

    public function show(string $slug): View
    {
        return view('public.blog.show', ['slug' => $slug]);
    }

    public function feed(): Response
    {
        $updated = now();
        $posts = [
            [
                'slug' => 'welcome-to-the-festival',
                'title' => __('Welcome to the festival blog'),
                'description' => __('News, interviews, and behind-the-scenes stories.'),
            ],
            [
                'slug' => 'artist-spotlight',
                'title' => __('Artist spotlight: voices from last year'),
                'description' => __('News, interviews, and behind-the-scenes stories.'),
            ],
            [
                'slug' => 'program-preview',
                'title' => __('Program preview and map tips'),
                'description' => __('News, interviews, and behind-the-scenes stories.'),
            ],
        ];

        return response()
            ->view('public.blog.feed', ['posts' => $posts, 'updated' => $updated])
            ->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }
}
