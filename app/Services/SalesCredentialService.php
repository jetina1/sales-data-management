<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\User;

class SalesCredentialService
{
    public function firstNameKey(string $firstName): string
    {
        $letters = preg_replace('/[^A-Za-z]/', '', trim($firstName));

        return strtoupper($letters !== '' ? $letters : 'STAFF');
    }

    public function usernameFrom(string $firstName, string $phone, UserRole $role): string
    {
        $base = $this->firstNameKey($firstName);

        if ($role === UserRole::Admin) {
            return $base.'AR';
        }

        $normalized = User::normalizePhone($phone) ?? preg_replace('/\D+/', '', $phone);
        $suffix = substr($normalized, -2) ?: '00';

        return $base.$suffix;
    }

    public function passwordFrom(string $firstName): string
    {
        return $this->firstNameKey($firstName).'1234';
    }

    public function uniqueUsername(string $firstName, string $phone, UserRole $role): string
    {
        $base = $this->usernameFrom($firstName, $phone, $role);
        $username = $base;
        $counter = 1;

        while (User::query()->where('username', $username)->exists()) {
            $username = $base.$counter;
            $counter++;
        }

        return $username;
    }

    public function uniqueEmail(string $username): string
    {
        $base = strtolower($username);
        $email = "{$base}@sales.arcane.local";
        $counter = 1;

        while (User::query()->where('email', $email)->exists()) {
            $email = "{$base}{$counter}@sales.arcane.local";
            $counter++;
        }

        return $email;
    }
}
