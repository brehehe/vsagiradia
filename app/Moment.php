<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Moment extends Model
{
    protected $guarded = ['id'];

    public function stories()
    {
        return $this->hasMany('App\Story');
    }
}
