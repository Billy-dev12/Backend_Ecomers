<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Jika tidak ada user yang login, langsung return JSON
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda harus login terlebih dahulu untuk mengakses endpoint ini'
            ], 401);
        }

        $user = auth()->user();
        $roles = explode('|', $role);

        if (!in_array($user->peran, $roles)) {
            $allowedRoles = implode(', ', $roles);
            return response()->json([
                'success' => false,
                'message' => "Anda tidak memiliki akses ke endpoint ini. Role yang dibutuhkan: {$allowedRoles}. Role anda saat ini: {$user->peran}"
            ], 403);
        }

        return $next($request);
    }
}