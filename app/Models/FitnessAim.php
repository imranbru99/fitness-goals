<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FitnessAim extends Model
{
    protected $table = 'fitness_aims';

    protected $fillable = ['aim', 'measure', 'target', 'by_date'];

    protected $casts = ['by_date' => 'date'];
}
