<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class IconsController extends Controller
{
    /**
     * Auto-invoke and return a listing of the surroundings model.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke()
    {
        $strings = Cache::remember('icons.js', (in_array(config('app.env'), ['production', 'staging'])) ? 300 : 0, function () {
            /** @var array $files */
            $files = glob(public_path('images/pictos/*.svg'));
            $strings = [];

            foreach ($files as $file) {
                $name = Str::camel(basename($file, '.svg'));
                $strings[$name] = file_get_contents($file);
            }

            return $strings;
        });

        return $strings;
    }
}
