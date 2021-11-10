<?php

namespace App\Support;

trait Common
{
    /**
     * Detach the data
     * Used also for log the activity ;).
     *
     * @param mixed  $model_data  The model used for the test then sync
     * @param array  $new_data    The new data for the sync
     * @param string $log         The message used for the log
     * @param mixed  $performedOn The model used for the performedOn
     * @param mixed  $causedBy    The model used for the causedBy
     *
     * @return void
     */
    private function detachActivityLog(
        $model_data,
        array $new_data,
        string $log,
        $performedOn,
        $causedBy
    ) {
        $old_data = $model_data->get()->pluck('id')->toArray();

        $model_data->detach($new_data);

        activity()
            ->performedOn($performedOn)
            ->causedBy($causedBy)
            ->withProperties([
                'attributes' => (object) [$new_data],
                'old'        => (object) $old_data,
            ])
            ->log($log);
    }

    /**
     * Sync the data if needed (not the same as previous)
     * Used also for log the activity ;).
     *
     * @param mixed  $model_data  The model used for the test then sync
     * @param array  $new_data    The new data for the sync
     * @param string $log         The message used for the log
     * @param mixed  $performedOn The model used for the performedOn
     * @param mixed  $causedBy    The model used for the causedBy
     * @param bool   $compare     If a comparaison is needed
     *
     * @return void
     */
    private function syncActivityLog(
        $model_data,
        array $new_data,
        string $log,
        $performedOn,
        $causedBy,
        $compare = true
    ) {
        $old_data = $model_data->get()->pluck('id')->toArray();

        if ($compare) {
            if (array_diff($old_data, $new_data) !== array_diff($new_data, $old_data)) {
                $model_data->sync($new_data);

                activity()
                    ->performedOn($performedOn)
                    ->causedBy($causedBy)
                    ->withProperties([
                        'attributes' => (object) $new_data,
                        'old'        => (object) $old_data,
                    ])
                    ->log($log);
            }
        } else {
            $model_data->sync($new_data);

            activity()
                ->performedOn($performedOn)
                ->causedBy($causedBy)
                ->withProperties([
                    'attributes' => (object) $new_data,
                    'old'        => (object) $old_data,
                ])
                ->log($log);
        }
    }

    /**
     * Sync the data whithout detaching the previous
     * Used also for log the activity ;).
     *
     * @param mixed  $model_data  The model used for the test then sync
     * @param array  $new_data    The new data for the sync
     * @param string $log         The message used for the log
     * @param mixed  $performedOn The model used for the performedOn
     * @param mixed  $causedBy    The model used for the causedBy
     *
     * @return void
     */
    private function syncWithoutDetachingActivityLog(
        $model_data,
        array $new_data,
        string $log,
        $performedOn,
        $causedBy
    ) {
        $old_data = $model_data->get()->pluck('id')->toArray();

        $model_data->syncWithoutDetaching($new_data);

        activity()
            ->performedOn($performedOn)
            ->causedBy($causedBy)
            ->withProperties([
                'attributes' => (object) $new_data,
                'old'        => (object) $old_data,
            ])
            ->log($log);
    }
}
