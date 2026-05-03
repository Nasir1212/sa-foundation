<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SaveFormDataBeforeLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        
        if (!auth()->check()) {
        session([
            'intended_form_data' => $request->except(['_token', '_method']),
            'intended_action'    => $request->route()->getActionName(), // Geting  Which Method & controller
        ]);

        return redirect()->route('log_form')->with('info', 'Login to complete your submission.');
    }

        return $next($request);
    }
}
