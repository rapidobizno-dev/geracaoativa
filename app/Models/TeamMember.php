<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Position; 
use Illuminate\Database\Eloquent\SoftDeletes;

class TeamMember extends Model
{
    use SoftDeletes;

    protected $table = 'teamMembers';

    protected $fillable = [
        'name',
        'position_id',
        'photo',
    ];

    // Relacionamento: um membro pertence a um cargo
    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }
}
