<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Visit;

class TrackVisits
{
    public function handle($request, Closure $next)
    {
        Visit::create([
            'url' => $request->fullUrl(),
            'ip'  => $request->ip(),
        ]);

        return $next($request);
    }
}
