<?php

namespace App\Providers;

use DOMDocument;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class BladeServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        /*
        |---------------------------------------------------------------------
        | @isnull / @isnotnull
        |---------------------------------------------------------------------
        */
        Blade::directive('isnull', function ($expression) {
            return "<?php if (is_null({$expression})) : ?>";
        });

        Blade::directive('endisnull', function ($expression) {
            return '<?php endif; ?>';
        });

        Blade::directive('isnotnull', function ($expression) {
            return "<?php if (! is_null({$expression})) : ?>";
        });

        Blade::directive('endisnotnull', function ($expression) {
            return '<?php endif; ?>';
        });

        /*
        |---------------------------------------------------------------------
        | @mix
        |---------------------------------------------------------------------
        */
        Blade::directive('mix', function ($expression) {
            if (str_ends_with($expression, ".css'")) {
                return '<link rel="stylesheet" href="<?php echo mix('.$expression.') ?>">';
            }

            if (str_ends_with($expression, ".js'")) {
                return '<script src="<?php echo mix('.$expression.') ?>"></script>';
            }

            return "<?php echo mix({$expression}); ?>";
        });

        /*
        |---------------------------------------------------------------------
        | @inline
        |---------------------------------------------------------------------
        */
        Blade::directive('inline', function ($expression) {
            $include = "//  {$expression}\n".
                    "<?php include public_path({$expression}) ?>\n";
            if (str_ends_with($expression, ".html'")) {
                return $include;
            }

            if (str_ends_with($expression, ".css'")) {
                return "<style>\n".$include.'</style>';
            }

            if (str_ends_with($expression, ".js'")) {
                return "<script>\n".$include.'</script>';
            }
        });

        /*
        |---------------------------------------------------------------------
        | @routeis | @routeisnot
        |---------------------------------------------------------------------
        */
        Blade::directive('routeis', function ($expression) {
            return "<?php if (fnmatch({$expression}, Route::currentRouteName())) : ?>";
        });

        Blade::directive('endrouteis', function ($expression) {
            return '<?php endif; ?>';
        });

        Blade::directive('routeisnot', function ($expression) {
            return "<?php if (! fnmatch({$expression}, Route::currentRouteName())) : ?>";
        });

        Blade::directive('endrouteisnot', function ($expression) {
            return '<?php endif; ?>';
        });

        Blade::directive('routeispartof', function ($expression) {
            return "<?php if (fnmatch({$expression}, Route::currentRouteName())) : ?>";
        });

        Blade::directive('endrouteispartof', function ($expression) {
            return '<?php endif; ?>';
        });

        Blade::directive('routeisnotpartof', function ($expression) {
            return "<?php if (! fnmatch({$expression}, Route::currentRouteName())) : ?>";
        });

        Blade::directive('endrouteisnotpartof', function ($expression) {
            return '<?php endif; ?>';
        });

        /*
        |---------------------------------------------------------------------
        | @dump, @dd
        |---------------------------------------------------------------------
        */
        Blade::directive('dump', function ($expression) {
            return "<?php dump({$expression}); ?>";
        });

        Blade::directive('dd', function ($expression) {
            return "<?php dd({$expression}); ?>";
        });

        /*
        |---------------------------------------------------------------------
        | @pushonce
        |---------------------------------------------------------------------
        */
        Blade::directive('pushonce', function ($expression) {
            list($pushName, $pushSub) = explode(':', trim(substr($expression, 1, -1)));
            $key = '__pushonce_'.str_replace('-', '_', $pushName).'_'.str_replace('-', '_', $pushSub);

            return "<?php if(! isset(\$__env->{$key})): \$__env->{$key} = 1; \$__env->startPush('{$pushName}'); ?>";
        });

        Blade::directive('endpushonce', function () {
            return '<?php $__env->stopPush(); endif; ?>';
        });

        /*
        |---------------------------------------------------------------------
        | @repeat
        |---------------------------------------------------------------------
        */
        Blade::directive('repeat', function ($expression) {
            return "<?php for (\$iteration = 0 ; \$iteration < (int) {$expression}; \$iteration++): ?>";
        });

        Blade::directive('endrepeat', function ($expression) {
            return '<?php endfor; ?>';
        });

        /*
        |---------------------------------------------------------------------
        | @data
        |---------------------------------------------------------------------
        */
        Blade::directive('data', function ($expression) {
            $output = 'collect((array) '.$expression.')
                ->map(function($value, $key) {
                    return "data-{$key}=\"{$value}\"";
                })
                ->implode(" ")';

            return "<?php echo {$output}; ?>";
        });

        /*
        |---------------------------------------------------------------------
        | {? $old_section = "whatever" ?}
        |---------------------------------------------------------------------
        */
        Blade::extend(function ($value) {
            return preg_replace('/\{\?(.+)\?\}/', '<?php ${1} ?>', $value);
        });

        /*
        |---------------------------------------------------------------------
        | @admin
        |---------------------------------------------------------------------
        */
        Blade::directive('admin', function ($expression) {
            return '<?php if (auth()->check() && auth()->user()->isAdministrator()) : ?>';
        });

        Blade::directive('endadmin', function ($expression) {
            return '<?php endif; ?>';
        });

        /*
        |---------------------------------------------------------------------
        | @svg
        |---------------------------------------------------------------------
        */
        Blade::directive('svg', function ($arguments) {
            // Funky madness to accept multiple arguments into the directive
            list($path, $class) = array_pad(explode(',', trim($arguments, '() ')), 2, '');
            $path = trim($path, "' ");
            $class = trim($class, "' ");

            // Create the dom document as per the other answers
            $svg = new DOMDocument();
            $svg->load(public_path($path));
            if ($svg->documentElement) {
                $oldClass = $svg->documentElement->getAttribute('class');

                $svg->documentElement->setAttribute('class', (('' != $oldClass) ? $oldClass.' ' : '').$class);
            }

            return $svg->saveXML($svg->documentElement);
        });
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
    }
}
