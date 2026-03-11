<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        // Busca os eventos para a listagem principal
        $events = Event::orderBy('date', 'desc')->get();
        return view('site.event.index', compact('events'));
    }

    public function detail($slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        return view('site.event.detail.index', compact('event'));
    }
}
