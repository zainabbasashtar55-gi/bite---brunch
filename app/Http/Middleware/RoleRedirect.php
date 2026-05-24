<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleRedirect
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {

            if (Auth::user()->role === 'admin') {
                return redirect('/menus.index');
            }

            if (Auth::user()->role === 'user') {
                return redirect('/home');   
            }
        }

        return $next($request);
    }
}
