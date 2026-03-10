<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TeamMember; // <- ESSA LINHA é necessária

class Position extends Model
{


    protected $table = 'positions'; // opcional, Laravel deduz automaticamente

    protected $fillable = [
        'name',
        'description',
    ];

    // Relacionamento: um cargo tem vários membros
    public function teamMembers()
    {
        return $this->hasMany(TeamMember::class, 'position_id');
    }
}
