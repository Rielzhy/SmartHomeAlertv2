<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reading extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['temperature', 'distance_cm'];

    protected function casts(): array
    {
        return ['temperature' => 'float', 'distance_cm' => 'float'];
    }
}
