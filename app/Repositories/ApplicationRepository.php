<?php

namespace App\Repositories;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Repositories\Contracts\ApplicationRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ApplicationRepository implements ApplicationRepositoryInterface
{
    public function create(array $attributes): Application
    {
        return Application::query()->create($attributes);
    }

    public function update(Application $application, array $attributes): bool
    {
        return $application->update($attributes);
    }

    public function paginateByStatusWithFilters(ApplicationStatus $status, array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = Application::query()
            ->where('status', $status)
            ->latest();

        if (! empty($filters['name'])) {
            $query->where('name', 'like', '%'.$filters['name'].'%');
        }
        if (! empty($filters['surname'])) {
            $query->where('surname', 'like', '%'.$filters['surname'].'%');
        }
        if (! empty($filters['email'])) {
            $query->where('email', 'like', '%'.$filters['email'].'%');
        }
        if (! empty($filters['phone'])) {
            $query->where('phone', 'like', '%'.$filters['phone'].'%');
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function countByStatus(ApplicationStatus $status): int
    {
        return Application::query()->where('status', $status)->count();
    }

    public function getApprovedWithApprovalDate(): Collection
    {
        return Application::query()
            ->where('status', ApplicationStatus::Approved)
            ->whereNotNull('approved_at')
            ->orderByDesc('approved_at')
            ->get();
    }
}
