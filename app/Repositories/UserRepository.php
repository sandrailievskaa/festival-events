<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    public function updateProfile(User $user, array $attributes, ?string $plainPassword = null): User
    {
        $user->fill($attributes);

        if ($plainPassword !== null && $plainPassword !== '') {
            $user->password = $plainPassword;
        }

        $user->save();

        return $user->refresh();
    }
}
