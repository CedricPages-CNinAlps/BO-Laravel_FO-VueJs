<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class PhpSetLocale
{
    /**
     * Set the locale definied in the env.
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        setlocale(LC_ALL, config('app.php_locale'));
        setlocale(LC_TIME, config('app.locale'));
        App::setLocale(config('app.locale'));
        Carbon::setLocale(config('app.php_locale'));

        return $next($request);
    }
}
