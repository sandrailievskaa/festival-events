<?php

namespace App\Repositories\Contracts;

use App\Models\User;

interface UserRepositoryInterface
{
    public function updateProfile(User $user, array $attributes, ?string $plainPassword = null): User;
}
