<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingTentang extends Model
{
    protected $table = 'landing_tentangs';

    protected $fillable = [
        'key',
        'value',
        'status',
    ];
}
