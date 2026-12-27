<?php

namespace Database\Seeders;

use App\Models\User;
use RuntimeException;

/** Creates the sample login accounts. The shared password comes from SEED_PASSWORD in .env. */
class SampleUsers
{
    public static function make(string $email, string $name, string $role): User
    {
        $password = config('seed.password') ?: throw new RuntimeException('Set SEED_PASSWORD in .env before seeding.');
        $user = User::firstOrNew(['email' => $email]);
        $user->fill(['name' => $name, 'password' => $password]);
        $user->role = $role;
        $user->save();

        return $user;
    }
}
