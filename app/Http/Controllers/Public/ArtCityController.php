<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class ArtCityController extends Controller
{
    public function __invoke(): View
    {
        return view('public.art-city');
    }
}
