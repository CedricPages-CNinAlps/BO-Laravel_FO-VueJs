<?php

namespace App\Traits;

use Spatie\Activitylog\Models\Activity;

trait TraceActivities
{
    /**
     * Which attributes need to be monitored.
     *
     * @var array
     */
    protected static $logAttributes = ['*'];

    /**
     * Determines if only what has been modified is logged.
     *
     * @var bool
     */
    protected static $logOnlyDirty = true;

    /**
     * Get the activities performe by and to this model.
     * Relationship with \Spatie\Activitylog\Models\Activity.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\Spatie\Activitylog\Models\Activity>
     */
    public function traceActivities()
    {
        return $this->traceActivitiesOn()->union($this->traceActivitiesTo());
    }

    /**
     * Get the activities performe to this model.
     * Relationship with \Spatie\Activitylog\Models\Activity.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function traceActivitiesOn()
    {
        return $this->hasMany(
            Activity::class,
            'causer_id',
            'id'
        )
            ->where('causer_type', '=', get_class());
    }

    /**
     * Get the activities performe to this model.
     * Relationship with \Spatie\Activitylog\Models\Activity.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function traceActivitiesTo()
    {
        return $this->hasMany(
            Activity::class,
            'subject_id',
            'id'
        )
            ->where('subject_type', '=', get_class());
    }
}
