<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ApplicationClear extends Command
{
    protected $description = 'Remove all caches';

    protected $signature = 'app:clear';

    public function handle()
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('event:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');
        $this->info('Commands finished successfully');
    }

    /**
     * Hide this from the console list.
     */
    protected $hidden = false;
}
