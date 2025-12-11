<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminOnly
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $admins = array_map('trim', explode(',', (string)env('ADMIN_EMAILS',
        '')));

        if (!in_array(Auth::user()->email, $admins, true)) {
            abort(403, 'このページにアクセスできません。');
        }

        return $next($request);
    }
}