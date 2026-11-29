<?php

namespace App\Models\Concerns;

use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * Refonte-BO (B8) : chaque création, modification et suppression faite dans le BO est notée dans le journal
 * d'activité (qui, quand, avant/après), pour l'écran Comptes > Historique et sa restauration.
 * Les suppressions gardent toutes les valeurs : c'est la corbeille.
 */
trait Historise
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logExcept(['password', 'remember_token', 'totp_secret', 'created_at', 'updated_at'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
