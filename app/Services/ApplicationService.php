<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Mail\ApplicationApprovedMail;
use App\Mail\ApplicationRejectedMail;
use App\Mail\ApplicationSubmittedMail;
use App\Models\Application;
use App\Repositories\Contracts\ApplicationRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ApplicationService
{
    public function __construct(
        private ApplicationRepositoryInterface $applications,
    ) {}

    public function submitArtistApplication(array $validated): Application
    {
        $application = $this->applications->create([
            ...$validated,
            'status' => ApplicationStatus::Pending,
        ]);

        Mail::to($application->email)->send(new ApplicationSubmittedMail($application));

        return $application;
    }

    public function paginateForAdmin(array $filters, int $perPage = 15): array
    {
        $statusValue = $filters['status'] ?? ApplicationStatus::Pending->value;
        $status = ApplicationStatus::from($statusValue);
        $applications = $this->applications->paginateByStatusWithFilters($status, $filters, $perPage);

        return [
            'applications' => $applications,
            'currentStatus' => $status,
            'filters' => $filters,
        ];
    }

    public function reviewApplication(
        Application $application,
        ApplicationStatus $newStatus,
        string $adminMessage,
        int $reviewerUserId,
    ): Application {
        return DB::transaction(function () use ($application, $newStatus, $adminMessage, $reviewerUserId): Application {
            $this->applications->update($application, [
                'status' => $newStatus,
                'admin_message' => $adminMessage,
                'reviewed_by' => $reviewerUserId,
                'approved_at' => $newStatus === ApplicationStatus::Approved ? now() : null,
            ]);

            $fresh = $application->fresh();

            DB::afterCommit(function () use ($fresh, $newStatus): void {
                if ($newStatus === ApplicationStatus::Approved) {
                    Mail::to($fresh->email)->send(new ApplicationApprovedMail($fresh));

                    return;
                }
                if ($newStatus === ApplicationStatus::Rejected) {
                    Mail::to($fresh->email)->send(new ApplicationRejectedMail($fresh));
                }
            });

            return $fresh;
        });
    }
}
