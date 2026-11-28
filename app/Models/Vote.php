<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    protected $fillable = ['election_id', 'user_id', 'candidate_id', 'position'];
}
