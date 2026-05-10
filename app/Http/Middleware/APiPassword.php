<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class APiPassword
{
     public function handle($request, Closure $next)
     {
         $apiPassword = $request->input('api_password');
     
     
         if ($apiPassword !== env('API_PASSWORD')) {
             return response()->json(['error' => 'api password مطلوب'], 403);
         }
     
         return $next($request);
     }
}
