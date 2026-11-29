<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\ActivityLogStatus;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_une_action_du_bo_est_journalisee()
    {
        app(ActivityLogStatus::class)->enable(); // coupé par défaut dans phpunit.xml
        activity()->withProperties(['attributes' => ['name' => 'x']])->log('modification');

        $this->assertSame('modification', Activity::sole()->description);
    }
}
