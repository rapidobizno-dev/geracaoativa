<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TeamMember; 
use Illuminate\Database\Eloquent\SoftDeletes;

class Position extends Model
{
    use SoftDeletes;

protected $fillable = [
    'name',
    'description'
];

    // Relacionamento: um cargo tem vários membros
    public function teamMembers()
    {
        return $this->hasMany(TeamMember::class, 'position_id');
    }
}
