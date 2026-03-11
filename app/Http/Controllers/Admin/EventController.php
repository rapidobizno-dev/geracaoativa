<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class EventController extends Controller
{


    public function index()
    {
        //
        $response['events'] = Event::orderByDesc('id')->get();
        return view('admin.events.list.index', $response);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('admin.events.create.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
 public function store(Request $request)
{
    $request->validate([
        'name' => ['required', 'string'],
        'category' => ['required', 'string'],
        'image' => ['nullable', 'image'],
        'date' => ['required', 'date'],
        'location' => ['required', 'string'],
        'description' => ['nullable', 'string'],
    ]);

    // 1. Pegar todos os dados validados (mais seguro que except)
    $data = $request->all();

    // 2. Gerar slug
    $data['slug'] = Str::slug($data['name']);

    // 3. Garantir que a chave 'image' existe no array, mesmo que vazia
    $data['image'] = null;

    // 4. Upload da imagem
    if ($request->hasFile('image') && $request->file('image')->isValid()) {
        $image = $request->file('image');
        $extension = $image->extension();
        $imageName = md5($image->getClientOriginalName() . strtotime('now')) . '.' . $extension;
        $image->move(public_path('img/events'), $imageName);
        $data['image'] = $imageName;
    }

    Event::create($data);

    return redirect()->route('admin.events.list')->with('success', 'Evento criado com sucesso!');
}


    public function show(Event $event)
    {
        //
        return view('admin.events.detail.index', ['event' => $event]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Event $event)
    {
        //
        $response['event'] = $event;
        return view('admin.events.edit.index', $response);
    }

    public function update(Request $request, Event $event)
{
    $request->validate([
        'name' => ['required', 'string'],
        'category' => ['required', 'string'],
        'image' => ['nullable', 'image'],
        'date' => ['required', 'date'],
        'location' => ['required', 'string'],
        'description' => ['nullable', 'string'],
    ]);

    $data = $request->except('_token');

    // Atualizar o slug se o nome mudou
    $data['slug'] = Str::slug($data['name']);

    if ($request->hasFile('image') && $request->file('image')->isValid()) {
        if ($event->image && file_exists(public_path('img/events/' . $event->image))) {
            unlink(public_path('img/events/' . $event->image));
        }

        $image = $request->file('image');
        $extension = $image->extension();
        $imageName = md5($image->getClientOriginalName() . strtotime('now')) . '.' . $extension;
        $image->move(public_path('img/events'), $imageName);
        $data['image'] = $imageName;
    }

    $event->update($data);

    return redirect()->route('admin.events.list')->with('success', 'Evento atualizado com sucesso!');
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Event $event)
    {
        //
        $event->delete();
        return redirect()->route('admin.events.list')->with('success', 'Evento deletado com sucesso!');
    }


}
