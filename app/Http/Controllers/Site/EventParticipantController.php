<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventParticipant;
use Illuminate\Http\Request;

class EventParticipantController extends Controller
{

    /**
     * Mostrar formulário de inscrição
     */
    public function create($event)
    {

        $event = Event::findOrFail($event);
        $events = Event::orderBy('name')->get();

        return view('site.participants.create.index', compact('event','events'));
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
            'phone' => ['required','string']
        ]);

        $participant = EventParticipant::create([
            'event_id' => $request->event_id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'status' => 'pending',
            'checked_in' => false
        ]);
return redirect()->route('site.participants.success', ['participant' => $participant->id]);

    }


    /**
     * Página de sucesso + QR Code
     */
    public function success(EventParticipant $participant)
    {
        return view('site.participants.success', compact('participant'));
    }


    /**
     * Check-in através do QR Code
     */
    public function checkin(EventParticipant $participant)
    {

        if(!$participant){
            return "Participante não encontrado";
        }

        

        $participant->update([
            'checked_in' => true,
            'checked_in_at' => now()
        ]);

        return view('site.participants.checkin', compact('participant'));
    }

}
