<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use App\Helpers\ImageOptimizer;

class BladeServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // Directive Blade pour images optimisées
        Blade::directive('optimizedImage', function ($expression) {
            return "<?php echo App\\Helpers\\ImageOptimizer::picture($expression); ?>";
        });
        
        // Directive pour images responsive
        Blade::directive('responsiveImage', function ($expression) {
            return "<?php echo App\\Helpers\\ImageOptimizer::responsiveImage($expression); ?>";
        });
    }
}
