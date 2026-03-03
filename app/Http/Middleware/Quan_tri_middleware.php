<?php

namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class Quan_tri_middleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $nguoi_dung = auth()->user();
        if (!$nguoi_dung || !$nguoi_dung->la_quan_tri)
        {
            abort(403, 'Bạn không có quyền truy cập vào trang này.');
        }
        return $next($request);
    }
}