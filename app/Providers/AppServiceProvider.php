<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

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
        View::composer('*', function ($view) {
            $userProfile = null;
            $role = null;

            if (Auth::check()) {
                $user = Auth::user();
                $role = $user->roles->pluck('name')->first(); 

                $profileMap = [
                    'admin' => [
                        'display_name' => 'Jeon Wonwoo',
                        'position' => 'Administrator',
                        'avatar' => '../assets/images/avatars/01.png',
                    ],
                    'kasir' => [
                        'display_name' => 'Kim Mingyu',
                        'position' => 'Kasir',
                        'avatar' => '../assets/images/avatars/avtar_1.png',
                    ],
                    'gudang' => [
                        'display_name' => 'Gudang Utama',
                        'position' => 'Gudang',
                        'avatar' => '../assets/images/avatars/avtar_2.png',
                    ],
                ];

                $userProfile = $profileMap[$role] ?? [
                    'display_name' => $user->name,
                    'position' => 'User',
                    'avatar' => '../assets/images/avatars/default.png',
                ];
            }

            $view->with('role', $role);
            $view->with('userProfile', $userProfile);
        });
    }
}
