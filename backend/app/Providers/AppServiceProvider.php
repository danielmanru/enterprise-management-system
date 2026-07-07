<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Sanctum::getAccessTokenFromRequestUsing(function ($request) {
        //     return $request->cookie('access_token');
        // });

        Gate::define('upload-file', function ($user, $tagetUser) {
            $user_company_accesses = $user->user_company_accesses;

            if ($user_company_accesses) {
                foreach ($user_company_accesses as $user_company_access) {
                    $roles = $user_company_access->roles;
                    foreach ($roles as $role) {
                        if ($role->permissions()->where('name', 'upload_file')->exists()) {
                            return true;
                        }
                    }
                }

            }

            return false;
        });
    }
}
