<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class language
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //لغة المتصفح الخاص بالمستخدم
        // $header= $request->header('accept-language');
        // $language=substr($header,0,2);
        //  $local=Auth::user()->profile->local;
        //  App::setlocale($local??$language);
        
      
        return $next($request);
    }
}
