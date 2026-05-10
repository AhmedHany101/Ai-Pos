<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class KitchenScreen
{
    
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !in_array(auth()->user()->role, ['admin','kitchen'])) {
            return response()->json(['status' => 'error', 'message' => 'لا يوجد صلاحية للوصول إلى هذا الطلب'], 403);
        }
        return $next($request);
    }
}
