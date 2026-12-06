<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('official.*', function ($view) {
            $pendingVerificationCount = User::where('role', 'resident')
                ->where('id_verification_status', 'pending')
                ->count();

            $view->with('pendingVerificationCount', $pendingVerificationCount);
        });
    }
}