<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReviewApplicationRequest;
use App\Http\Requests\Admin\SearchApplicationsRequest;
use App\Models\Application;
use App\Services\ApplicationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ApplicationController extends Controller
{
    public function __construct(
        private ApplicationService $applicationService,
    ) {}

    public function index(SearchApplicationsRequest $request): View
    {
        $data = $this->applicationService->paginateForAdmin($request->validated());

        return view('admin.applications.index', $data);
    }

    public function show(Application $application): View
    {
        $application->load('reviewer');

        return view('admin.applications.show', ['application' => $application]);
    }

    public function update(ReviewApplicationRequest $request, Application $application): RedirectResponse
    {
        $status = ApplicationStatus::from($request->validated('status'));

        $this->applicationService->reviewApplication(
            $application,
            $status,
            $request->validated('admin_message'),
            (int) $request->user()->id,
        );

        return redirect()
            ->route('admin.applications.index')
            ->with('success', __('Application updated. The applicant was notified by email.'));
    }
}
