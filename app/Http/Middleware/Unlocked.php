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
        if (! $request->session()->has('owner')) {
            return redirect()->route('home');
        }
        $owner = app(Vault::class)->owner();
        if (! $owner['hash'] || $request->session()->get('owner') !== $owner['fingerprint']) {
            return redirect()->route('home');
        }
        $request->attributes->set('owner_email', $owner['email']);
        $response = $next($request);
        $response->headers->set('Cache-Control', 'private, no-store');
        $response->headers->set('Referrer-Policy', 'no-referrer');

        return $response;
    }
}
