<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactSave extends Model
{
    use HasFactory;

    /**
     * S9 (RGPD) : chaque service ne voit que ses messages. RH : candidatures seulement ; commercial : tout sauf les
     * candidatures ; super admin et admin : tout.
     */
    public function scopeVisiblePour(Builder $query, ?User $user): Builder
    {
        return match ($user?->role) {
            config('groupemo.roles.rh') => $query->where('service', 'Recrutement'),
            config('groupemo.roles.commerce') => $query->where(fn ($q) => $q->where('service', '!=', 'Recrutement')->orWhereNull('service')),
            config('groupemo.roles.super'), config('groupemo.roles.admin') => $query,
            default => $query->whereRaw('1 = 0'),
        };
    }
}
