<?php

use Illuminate\Support\Facades\Auth;

if (!function_exists('AuthAdmin')) {
    function AuthAdmin()
    {
        $user = Auth::user();
        return $user && $user->role === 'admin' ? $user->admin : null;
    }
}

if (!function_exists('AuthPemilik')) {
    function AuthPemilik()
    {
        $user = Auth::user();
        return $user && $user->role === 'pemilik' ? $user->pemilik : null;
    }
}

if (!function_exists('AuthKasir')) {
    function AuthKasir()
    {
        $user = Auth::user();
        return $user && $user->role === 'kasir' ? $user->kasir : null;
    }
}
