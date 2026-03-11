<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Position;

class PositionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $response['positions'] = Position::orderByDesc('id')->get();

        return view('admin.positions.list.index', $response);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('admin.positions.create.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validação
        $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
        ]);

        // Criar a posição
        Position::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        // Redirecionar para a lista de posições
        return redirect()->route('admin.positions.list')
            ->with('success', 'Posição criada com sucesso!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
  
      public function show(Position $position)
{
    return view('admin.positions.detail.index', compact('position'));
}

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Position $position)
    {
        //
        return view('admin.positions.edit.index', ['position' => $position]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Position $position)
    {
        //
        $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
        ]);
        $position->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);
        return redirect()->route('admin.positions.list')->with('success', 'Posição atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Position $position)
    {
        //
        $position->delete();
        return redirect()->route('admin.positions.list')->with('success', 'Posição deletada com sucesso!');
    }
}
