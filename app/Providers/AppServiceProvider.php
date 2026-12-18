<?php

namespace App\Providers;

use App\Services\Catalog;
use App\Services\Payments\PaymentProvider;
use App\Services\Payments\SimulatedProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Catalog::class);
        $this->app->bind(PaymentProvider::class, fn () => match (config('bimbel.payment_provider')) {
            default => new SimulatedProvider(),
        });
    }

    public function boot(): void
    {
        Paginator::useTailwind();
        Blade::directive('idr', fn ($e) => "<?php echo \App\Support\Money::idr($e); ?>");
        Blade::directive('wib', fn ($e) => "<?php echo optional($e)?->copy()->timezone(config('bimbel.timezone_display'))->translatedFormat('d M Y H.i'); ?>");
        Blade::directive('tgl', fn ($e) => "<?php echo optional($e)?->copy()->timezone(config('bimbel.timezone_display'))->translatedFormat('d M Y'); ?>");
        \Carbon\Carbon::setLocale('id');
    }
}
