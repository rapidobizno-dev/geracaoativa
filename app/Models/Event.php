<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    //
    use SoftDeletes;
    protected $fillable = [
        'name',
        'category',
        'image',
        'date',
        'location',
        'description',
        'slug',
    ];
    public function participants()
{
    return $this->hasMany(EventParticipant::class);
}
}
