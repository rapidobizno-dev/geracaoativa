<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventParticipant;
use App\Models\Event;
use Illuminate\Http\Request;

class EventParticipantController extends Controller
{

    /**
     * Listar participantes
     */
    public function index()
    {
        $participants = EventParticipant::with('event')
                        ->latest()
                        ->get();

        return view('admin.participants.list.index', [
            'participants' => $participants
        ]);
    }


    /**
     * Formulário criar participante
     */
    public function create()
    {
        $events = Event::orderBy('name')->get();

        return view('admin.participants.create.index', compact('events'));
    }


    /**
     * Guardar inscrição
     */
    public function store(Request $request)
    {
        $request->validate([
            'event_id' => ['required','exists:events,id'],
            'name' => ['required','string','max:255'],
            'email' => ['required','email'],
            'phone' => ['nullable','string']
        ]);

        EventParticipant::create([
            'event_id' => $request->event_id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'status' => 'pending',
            'checked_in' => false
        ]);

        return redirect()
                ->route('admin.participants.index')
                ->with('success','Inscrição realizada com sucesso!');
    }


    /**
     * Ver detalhes
     */
   public function show($id)
{
    $participant = EventParticipant::findOrFail($id);

    return view('admin.participants.detail.index', compact('participant'));
}



    /**
     * Formulário editar
     */
    public function edit(EventParticipant $participant)
    {
        $events = Event::orderBy('name')->get();

        return view('admin.participants.edit.index', compact(
            'participant',
            'events'
        ));
    }


    /**
     * Atualizar participante
     */
    public function update(Request $request, EventParticipant $participant)
    {
        $request->validate([
            'event_id' => ['required','exists:events,id'],
            'name' => ['required','string'],
            'email' => ['required','email'],
            'phone' => ['nullable','string']
        ]);

        $participant->update([
            'event_id' => $request->event_id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone
        ]);

        return redirect()
                ->route('admin.participants.list')
                ->with('success','Participante atualizado!');
    }


    /**
     * Apagar inscrição
     */
    public function destroy(EventParticipant $participant)
    {
        $participant->delete();

        return redirect()
                ->route('admin.participants.list')
                ->with('success','Inscrição removida!');
    }







    /**
     * Check-in do participante (QR Code)
     */
    public function checkin(EventParticipant $participant)
    {

        if($participant->checked_in){
            return redirect()
                ->back()
                ->with('error','Este QR Code já foi utilizado!');
        }

        $participant->update([
            'checked_in' => true,
            'checked_in_at' => now()
        ]);

        return redirect()
                ->back()
                ->with('success','Check-in realizado com sucesso!');
    }

}
