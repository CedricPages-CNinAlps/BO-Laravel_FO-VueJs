<?php

namespace App\Models;

use App\Models\Concerns\Historise;
use Illuminate\Database\Eloquent\Model;

/** Un réglage de design du BO (clé de config/design.php). Absent = valeur de la charte. */
class DesignSetting extends Model
{
    use Historise;

    protected $fillable = ['cle', 'valeur'];
}
