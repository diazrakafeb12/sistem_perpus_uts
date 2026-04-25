<?php

if (!function_exists('isRole')) {
    function isRole(string $role): bool
    {
        return auth()->check() && auth()->user()->role === $role;
    }
}