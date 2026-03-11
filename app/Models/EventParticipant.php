<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventParticipant extends Model
{
    use SoftDeletes; // Removemos o HasFactory daqui

    // Vincula o Model à tabela correta da sua migration
    protected $table = 'participants';

    protected $fillable = [
        'event_id',
        'name',
        'email',
        'phone',
        'checked_in',
        'checked_in_at'
    ];

    protected $casts = [
        'checked_in' => 'boolean',
        'checked_in_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
