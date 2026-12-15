<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Allow only authenticated users whose role_id === 1 (admin).
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('admin.login');
        }

        if ((int) Auth::user()->role_id !== 1) {
            abort(403, 'Unauthorized. Admins only.');
        }

        return $next($request);
    }
}
