<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;

class HomeController extends Controller
{
    //
       public function index()
    {
        // Pega todos os eventos ativos
        $events = Event::orderBy('date','asc')->get();

        return view('site.home.index', compact('events'));
    }
}
