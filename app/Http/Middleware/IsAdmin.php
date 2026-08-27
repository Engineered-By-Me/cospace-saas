<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    
    
        
        public function handle(Request $request, Closure $next): Response
{
    // التحقق من أن المستخدم مسجل دخول وتأكيد أن دوره هو مدير (admin)
    if (auth()->check() && auth()->user()->role === 'admin') {
        return $next($request); // السماح له بالمرور بسلام
    }

    // إذا كان مستخدماً عادياً، يتم طرده لصفحة المكاتب مع رسالة تحذيرية
    return redirect()->route('spaces.index')->with('error', 'عذراً، أنت لا تملك صلاحيات المدير لدخول هذه الصفحة!');
}

    }

