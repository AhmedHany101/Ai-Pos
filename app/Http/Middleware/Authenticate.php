<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;
use Closure;
use Illuminate\Support\Facades\Auth;

class Authenticate extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            // Return null to prevent redirection in API requests
            return null;
        }

        return null; // Prevent default Laravel redirect behavior
    }

    /**
     * Handle unauthenticated API requests with a detailed JSON response.
     */
    protected function unauthenticated($request, array $guards)
    {
        $message = 'يجب تسجيل الدخول !'; // Default message: "You must log in!"

        // Check if the request has an authorization token
        if ($request->bearerToken()) {
            $message = 'انتهت صلاحية الجلسة، يرجى تسجيل الدخول مرة أخرى.'; // "Session expired, please log in again."
        }

        abort(response()->json([
            'error' => $message,
            'status' => 401,
        ], 401));
    }
}
