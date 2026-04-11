<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectIfEditor
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user && $user->role === 'editor') {
            // Redireciona editor diretamente para a lista de eventos
            return redirect()->route('admin.events.list');
        }

        // Se for admin, continua normalmente
        return $next($request);
    }
}
