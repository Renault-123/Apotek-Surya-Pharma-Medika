<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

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
        // @rp($angka) menghasilkan Rp18.700
    Blade::directive('rp', fn ($e) => '<?php echo \'Rp\' . number_format((int) (' . $e . '), 0, \',\', \'.\'); ?>');

    }
}
