<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Substory extends Model
{
    protected $guarded = ['id'];

    // public function photo()
    // {
    //     return $this->belongsTo(Photo::class,'photo_id');
    // }

    // public function video()
    // {
    //     return $this->belongsTo(Video::class,'video_id');
    // }

    public function files()
    {
        return $this->belongsTo(File::class,'file_id');
    }
}
