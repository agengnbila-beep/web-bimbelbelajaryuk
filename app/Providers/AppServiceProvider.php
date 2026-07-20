<?php

namespace App\Providers;
use Illuminate\Support\Facades\View;
use App\Models\Pendaftaran;
use App\Models\Pembayaran;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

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
        
        View::composer('layouts.admin', function ($view) {
            $notifPendaftaran = Pendaftaran::whereIn('status', ['Pending', 'menunggu'])->count();
            $notifPembayaran  = Pembayaran::where('status', 'Pending')->count();

            $view->with([
                'notifPendaftaran' => $notifPendaftaran,
                'notifPembayaran'  => $notifPembayaran,
                'notifTotal'       => $notifPendaftaran + $notifPembayaran,
            ]);
        });

        Paginator::useBootstrap();
    }
}
