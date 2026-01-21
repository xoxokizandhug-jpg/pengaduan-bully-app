<?php

namespace App\Support;

use App\Models\User;

class AuthSession
{
    public static function id(): ?int
    {
        return session('auth_id');
    }

    public static function check(): bool
    {
        return (bool) session('auth_id');
    }

    public static function user(): ?User
    {
        $id = self::id();
        if (!$id) return null;

        return User::find($id);
    }

    public static function levelId(): ?int
    {
        return self::user()?->level;
    }

    public static function isAdmin(): bool
    {
        return self::levelId() === 1;
    }

    public static function isSiswa(): bool
    {
        return self::levelId() === 2;
    }

    public static function isInstruktur(): bool
    {
        return self::levelId() === 3;
    }

    public static function isWaliKelas(): bool
    {
        return self::levelId() === 4;
    }
}
