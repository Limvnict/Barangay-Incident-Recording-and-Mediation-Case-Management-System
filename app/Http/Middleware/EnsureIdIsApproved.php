<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureIdIsApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if ($user && $user->role === 'resident') {
            if ($user->id_verification_status !== 'approved') {
                // Kung sinubukang pumunta sa ibang resident pages habang pending/rejected
                if (!$request->routeIs('resident.verification-status') && !$request->routeIs('resident.reupload-id')) {
                    return redirect()->route('resident.verification-status');
                }
            }
        }

        return $next($request);
    }
}