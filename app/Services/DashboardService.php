<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Repositories\Contracts\ApplicationRepositoryInterface;

class DashboardService
{
    public function __construct(
        private ApplicationRepositoryInterface $applications,
    ) {}

    public function getDashboardData(): array
    {
        $approved = $this->applications->getApprovedWithApprovalDate();

        $approvedByYear = $approved->groupBy(fn (Application $application) => (string) $application->approvedYear());

        $pendingCount = $this->applications->countByStatus(ApplicationStatus::Pending);

        return [
            'approvedByYear' => $approvedByYear,
            'pendingCount' => $pendingCount,
        ];
    }
}
