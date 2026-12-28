<?php

namespace App\Http\Middleware;

use App\Vault;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Unlocked
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Vault::owner() || $request->session()->get('owner') !== Vault::fingerprint()) {
            return redirect()->route('home');
        }
        $response = $next($request);
        $response->headers->set('Cache-Control', 'private, no-store');
        $response->headers->set('Referrer-Policy', 'no-referrer');

        return $response;
    }
}
