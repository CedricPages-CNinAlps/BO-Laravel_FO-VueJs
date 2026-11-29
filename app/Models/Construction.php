<?php

namespace App\Models;

use App\Models\Concerns\Historise;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Construction extends Model
{
    use HasFactory, Historise;
}
