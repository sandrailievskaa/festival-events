<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class ArtistsController extends Controller
{
    public function __invoke(): View
    {
        return view('public.artists.index');
    }
}
