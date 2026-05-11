<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForcePasswordReset
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->must_reset_password
            && ! $request->routeIs('password.force-reset', 'logout')
            && ! $request->is('livewire*')
        ) {
            return redirect()->route('password.force-reset');
        }

        return $next($request);
    }
}
