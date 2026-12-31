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
        $readOnly = $request->session()->has('viewer');
        if (! $readOnly && ! $request->session()->has('owner')) {
            return redirect()->route('home');
        }
        $vault = app(Vault::class);
        $account = $readOnly ? $vault->viewer() : $vault->owner();
        if (! $account || ! $account['hash'] || $request->session()->get($readOnly ? 'viewer' : 'owner') !== $account['fingerprint']) {
            return redirect()->route('home');
        }
        if ($readOnly) {
            abort_unless($request->routeIs('projects', 'website.show', 'monitor.status', 'lock'), 403);
        }
        $request->attributes->set('read_only', $readOnly);
        $request->attributes->set('account_email', $account['email']);
        $response = $next($request);
        $response->headers->set('Cache-Control', 'private, no-store');
        $response->headers->set('Referrer-Policy', 'no-referrer');

        return $response;
    }
}
