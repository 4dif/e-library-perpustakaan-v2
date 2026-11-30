<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\View\Composers\DashboardComposer;
use App\View\Composers\AdminNotifikasiComposer;
use App\View\Composers\KatalogComposer;
use App\View\Composers\MemberPengingatComposer;

/**
 * FITUR TAMBAHAN
 * Menyuplai data ke view tanpa mengubah controller yang sudah ada.
 */
class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('admin.dashboard', DashboardComposer::class);
        View::composer('admin.layout.navbar', AdminNotifikasiComposer::class);
        View::composer('member.index', KatalogComposer::class);
        View::composer('member.layout.main', MemberPengingatComposer::class);
    }
}
