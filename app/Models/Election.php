<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Election extends Model
{
    protected $fillable = ['status', 'candidates'];

    protected $casts = ['candidates' => 'array'];

    public static function current()
    {
        return static::latest('id')->first() ?? static::create(['status' => 'setup']);
    }
}
