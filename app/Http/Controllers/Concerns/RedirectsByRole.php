<?php

declare(strict_types=1);

namespace App\Http\Controllers\Concerns;

use App\Models\User;

trait RedirectsByRole
{
    /**
     * Menentukan tujuan pengalihan berdasarkan peran pengguna.
     */
    protected function redirectPathForRole(User $user): string
    {
        return $user->isAdmin()
            ? route('admin.dashboard')
            : route('home');
    }
}