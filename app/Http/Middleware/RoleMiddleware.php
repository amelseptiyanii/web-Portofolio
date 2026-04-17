<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    { 
        //cek user jika belum login
        if (!$request->user()) {
            return redirect()->route('login')
                ->withErrors(['Silahkan login terlebih dahulu.']);
        }
        $userRole = $request->user()->role;

        //jika role user tidak sesuai route yang diminta
        if (!in_array($userRole)) {
            abort(403, 'Unauthorized');
        }
         return $next($request);
    }
}
