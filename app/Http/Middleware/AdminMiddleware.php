<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        error_log('CEK_ADMIN: driver=' . config('session.driver')
    . ' | ada_cookie=' . ($request->hasCookie(config('session.cookie')) ? 'ya' : 'tidak')
    . ' | admin_id=' . var_export(session('admin_id'), true));
    
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}