<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Position;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamMemberController extends Controller
{
    /**
     * Listar todos os membros da equipe
     */
    public function index()
    {
        $teamMembers = TeamMember::orderByDesc('id')->with('position')->get();
        return view('admin.teams.list.index', compact('teamMembers'));
    }

    /**
     * Formulário para criar novo membro
     */
    public function create()
    {
        $positions = Position::orderByDesc('id')->get();
        return view('admin.teams.create.index', compact('positions'));
    }

    /**
     * Salvar novo membro no banco
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string',
            'position_id' => 'required|exists:positions,id',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        if ($request->hasFile('photo')) {
            $image = $request->file('photo');
            $imageName = md5($image->getClientOriginalName() . now()) . '.' . $image->extension();
            $image->move(public_path('img/teams'), $imageName);
            $validatedData['photo'] = $imageName;
        }

        TeamMember::create($validatedData);

        return redirect()->route('admin.teams.list')
                         ->with('success', 'Membro da equipe criado com sucesso!');
    }

    /**
     * Mostrar detalhes de um membro
     */
    public function show(TeamMember $teamMember)
    {
        return view('admin.teams.detail.index', compact('teamMember'));
    }

    /**
     * Formulário para editar membro
     */
    public function edit(TeamMember $teamMember)
    {
        $positions = Position::orderByDesc('id')->get();
        return view('admin.teams.edit.index', compact('teamMember', 'positions'));
    }

    /**
     * Atualizar membro
     */
    public function update(Request $request, TeamMember $teamMember)
    {
        $validatedData = $request->validate([
            'name' => 'required|string',
            'position_id' => 'required|exists:positions,id',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

      if ($request->hasFile('photo')) {

            if ($teamMember->photo && file_exists(public_path('img/teams/' . $teamMember->photo))) {
                unlink(public_path('img/teams/' . $teamMember->photo));
            }

            $image = $request->file('photo');
            $imageName = md5($image->getClientOriginalName() . now()) . '.' . $image->extension();
            $image->move(public_path('img/teams'), $imageName);
            $validatedData['photo'] = $imageName;
        }

        $teamMember->update($validatedData);

        return redirect()->route('admin.teams.list')
                         ->with('success', 'Membro da equipe atualizado com sucesso!');
    }

    /**
     * Deletar membro
     */
    public function destroy(TeamMember $teamMember)
    {
        if ($teamMember->photo) {
            Storage::disk('public')->delete($teamMember->photo);
        }

        $teamMember->delete();

        return redirect()->route('admin.teams.list')
                         ->with('success', 'Membro da equipe deletado com sucesso!');
    }

   
}