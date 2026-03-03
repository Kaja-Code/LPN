<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

class AdminJwtMiddleware
{
   // AdminJwtMiddleware.php
public function handle(Request $request, Closure $next)
{
    \Log::info('--- Admin Middleware ---');
    \Log::info('URL: ' . $request->path());
    \Log::info('Session admin_id: ' . session('admin_id'));

    // API → JWT
    if ($request->is('api/*')) {
        try {
            $token = $request->cookie('admin_token') ?: JWTAuth::getToken();
            
            if ($token) {
                \Tymon\JWTAuth\Facades\JWTAuth::setToken($token);
                
                // Diagnostic logging
                $payload = \Tymon\JWTAuth\Facades\JWTAuth::getPayload()->toArray();
                \Log::info('JWT Payload for URL ' . $request->path() . ': ' . json_encode($payload));
                
                // Directly try to find the admin by the 'sub' claim to be sure
                $admin = \App\Models\Admin::find($payload['sub']);
                
                if ($admin) {
                    \Illuminate\Support\Facades\Auth::guard('admin')->setUser($admin);
                    \Log::info('Successfully authenticated admin ID: ' . $admin->id);
                    return $next($request);
                } else {
                    \Log::warning('Admin not found in database for ID: ' . $payload['sub']);
                }
            } else {
                \Log::warning('No JWT token found in cookie or header for API request');
            }
        } catch (\Exception $e) {
            \Log::error('JWT middleware error: ' . $e->getMessage());
        }

        return response()->json(['error' => 'Unauthorized'], 401);
    }

    // WEB → session
    if (session()->has('admin_id')) {
        $admin = \App\Models\Admin::find(session('admin_id'));
        if ($admin) {
            \Illuminate\Support\Facades\Auth::guard('admin')->setUser($admin);
            return $next($request);
        }
    }

    \Log::warning('Session missing → redirect login');
    return redirect('/admin');
}
}