<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class validUser
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // $user = $request->user(); //logged in user
        // if (!$user || $user->age <= 18) {
        //     return response('Access denied. You must be older than 18.', 403);
        // }
        echo "Middleware executed: User is valid."; 
        return $next($request);
    }
}
