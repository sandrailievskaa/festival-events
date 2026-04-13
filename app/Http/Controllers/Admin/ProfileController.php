<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAdminProfileRequest;
use App\Services\AdminProfileService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ProfileController extends Controller
{
    public function __construct(
        private AdminProfileService $adminProfileService,
    ) {}

    public function edit(): View
    {
        return view('admin.profile.edit', ['user' => auth()->user()]);
    }

    public function update(UpdateAdminProfileRequest $request): RedirectResponse
    {
        $this->adminProfileService->updateProfile(
            $request->user(),
            $request->safe()->only(['name', 'email', 'phone', 'address']),
            $request->filled('password') ? $request->validated('password') : null,
        );

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', __('Profile saved.'));
    }
}
