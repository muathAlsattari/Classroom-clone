<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MarkNotificationAsRead
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $nid = $request->query('nid');
        if ($nid && $request->user()) {
            $notification = $request->user()->unreadNotifications()->find($nid);
            if ($notification) {
                $notification->markAsRead();
            }
        }
         return $next($request);
    }  
}
