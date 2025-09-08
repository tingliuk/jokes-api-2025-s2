<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    protected $fillable = ['user_id', 'joke_id', 'vote'];

    public function joke()
    {
        return $this->belongsTo(Joke::class);
    }
}
