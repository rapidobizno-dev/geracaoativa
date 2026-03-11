<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;

class TeamMemberController extends Controller
{
    public function index()
    {
        // Busca todos os membros com as suas posições
        $team = TeamMember::with('position')->orderBy('name', 'asc')->get();

        // Retorna a view enviando a variável $team
        return view('site.team.index', compact('team'));
    }
}
