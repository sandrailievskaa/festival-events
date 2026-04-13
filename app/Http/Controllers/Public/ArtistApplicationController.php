<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreArtistApplicationRequest;
use App\Services\ApplicationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ArtistApplicationController extends Controller
{
    public function __construct(
        private ApplicationService $applicationService,
    ) {}

    public function create(): View
    {
        return view('public.work-with-us');
    }

    public function store(StoreArtistApplicationRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['portfolio']);

        if ($request->hasFile('portfolio')) {
            $data['portfolio_path'] = $request->file('portfolio')->store('application-portfolios', 'public');
        }

        $this->applicationService->submitArtistApplication($data);

        return redirect()
            ->route('work-with-us.create')
            ->with('success', __('Thank you. Your application has been received. A confirmation email has been sent.'));
    }
}
