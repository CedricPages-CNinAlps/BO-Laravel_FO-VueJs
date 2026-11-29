<?php

namespace App\Support;

use App\Models\ContactSave;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Activity;

/**
 * S3 et S4 (RGPD) : supprime les messages reçus plus vieux que la durée de conservation, avec leur pièce jointe,
 * et les fichiers envoyés sans formulaire depuis plus de 24 h. Lancée au plus une fois par jour, à l'arrivée d'un
 * message : pas besoin de tâche planifiée sur le serveur.
 */
class Purge
{
    public static function siNecessaire(): void
    {
        if (Cache::add('purge.messages', true, now()->endOfDay())) {
            self::lancer();
        }
    }

    /** @return array{messages: int, fichiers: int} */
    public static function lancer(): array
    {
        $disque = Storage::disk('local');
        $limite = now()->subMonths((int) config('groupemo.conservation_mois'));
        $messages = 0;
        ContactSave::where('created_at', '<', $limite)->each(function (ContactSave $m) use ($disque, &$messages) {
            if ($m->filename) {
                $disque->delete('filereceived/' . basename($m->filename));
            }
            $m->delete();
            $messages++;
        });

        $lies = ContactSave::whereNotNull('filename')->pluck('filename')->map(fn ($f) => basename($f))->flip();
        $fichiers = 0;
        foreach ($disque->files('filereceived') as $chemin) {
            if (! isset($lies[basename($chemin)]) && $disque->lastModified($chemin) < now()->subDay()->getTimestamp()) {
                $disque->delete($chemin);
                $fichiers++;
            }
        }

        // B8 : historique des modifications gardé 12 mois (config activitylog.delete_records_older_than_days)
        if (Schema::hasTable('activity_log')) {
            Activity::where('created_at', '<', now()->subDays((int) config('activitylog.delete_records_older_than_days')))->delete();
        }

        return compact('messages', 'fichiers');
    }
}
