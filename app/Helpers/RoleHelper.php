<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;

class RoleHelper
{
    /**
     * Verificar se o usuário tem um role específico
     */
    public static function hasRole($role): bool
    {
        if (!Auth::check()) {
            return false;
        }

        return Auth::user()->role === $role;
    }

    /**
     * Verificar se é admin
     */
    public static function isAdmin(): bool
    {
        return self::hasRole('admin');
    }

    /**
     * Verificar se é employee
     */
    public static function isEmployee(): bool
    {
        return self::hasRole('employee');
    }

    /**
     * Verificar se tem algum dos roles
     */
    public static function hasAnyRole($roles): bool
    {
        if (!Auth::check()) {
            return false;
        }

        $rolesArray = is_array($roles) ? $roles : [$roles];
        return in_array(Auth::user()->role, $rolesArray);
    }
}
