<?php

namespace App\Models;

use App\Models\Concerns\Historise;
use App\Models\Concerns\HasVisibility;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeaderOnglet extends Model
{
    use HasFactory, HasVisibility, Historise;
}
