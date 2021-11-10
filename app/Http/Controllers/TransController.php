<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;

class TransController extends Controller
{
    /**
     * Auto-invoke and return a listing of the surroundings model.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke()
    {
        $strings = Cache::remember('lang.js', (in_array(config('app.env'), ['production', 'staging'])) ? 300 : 0, function () {
            $lang = config('app.locale');

            /** @var array $files */
            $files = glob(resource_path('lang/'.$lang.'/*.php'));
            $strings = [];

            foreach ($files as $file) {
                $name = basename($file, '.php');
                $arrayTrans = require $file;

                $strings[$name] = recursive_array_replace(':app_name', config('app.name'), $arrayTrans);
            }

            return $strings;
        });

        return $strings;
    }
}

// Call on laravel
// {{ __('admin.page.title' ['app_name' => config('app.name')]) }}
// 'title' => 'Bienvenue sur :app_name bon voyage'
// Call on vuejs
// {{ i18n.admin.page.title }}
