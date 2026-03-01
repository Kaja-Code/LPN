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
                JWTAuth::setToken($token);
                $admin = JWTAuth::authenticate();
                \Log::info('JWT admin: ' . ($admin->id ?? 'none'));

                if ($admin) {
                    return $next($request);
                }
            }
        } catch (\Exception $e) {
            \Log::error('JWT error: ' . $e->getMessage());
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        \Log::warning('API unauthorized');
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    // WEB → session
    if (session()->has('admin_id')) {
        \Log::info('Session OK');
        return $next($request);
    }

    \Log::warning('Session missing → redirect login');
    return redirect('/admin');
}
}