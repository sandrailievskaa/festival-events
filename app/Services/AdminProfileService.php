<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;

class AdminProfileService
{
    public function __construct(
        private UserRepositoryInterface $users,
    ) {}

    public function updateProfile(User $user, array $profileFields, ?string $plainPassword = null): User
    {
        return $this->users->updateProfile($user, $profileFields, $plainPassword);
    }
}
