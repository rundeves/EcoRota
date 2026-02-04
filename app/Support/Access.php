<?php

namespace App\Support;

class Access
{
    public static function can(?string $role, string $perm): bool
    {
        $role = $role ?: 'motorista';
        $roles = (array) config("access.roles.{$role}", []);

        if (in_array('*', $roles, true)) return true;

        return in_array($perm, $roles, true);
    }
}
