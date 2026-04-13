<?php

namespace App\Repositories\Contracts;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ApplicationRepositoryInterface
{
    public function create(array $attributes): Application;

    public function update(Application $application, array $attributes): bool;

    public function paginateByStatusWithFilters(ApplicationStatus $status, array $filters, int $perPage = 15): LengthAwarePaginator;

    public function countByStatus(ApplicationStatus $status): int;

    public function getApprovedWithApprovalDate(): Collection;
}
