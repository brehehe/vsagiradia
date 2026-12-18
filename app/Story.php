<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Story extends Model
{
    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
        : static::where('nama', 'like', '%'.$query.'%')
        ->orWhere('created_at', 'like', '%'.$query.'%')
        ->orWhere('deskripsi', 'like', '%'.$query.'%');
    }

    public function substories()
    {
        return $this->hasMany('App\Substory');
    }
}
