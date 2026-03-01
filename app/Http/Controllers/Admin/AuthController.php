<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email','password');

        if (!$token = Auth::guard('admin')->attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        // Set session for web routes if session store is available
        if ($request->hasSession()) {
            $request->session()->put('admin_id', Auth::guard('admin')->id());
        }

        return response()->json([
            'success' => true,
            'token' => $token,
            'admin' => Auth::guard('admin')->user()
        ])->cookie('admin_token', $token, 60 * 24); // 24 hours
    }

    public function logout(Request $request)
    {
        try {
            if ($token = $request->cookie('admin_token')) {
                \Tymon\JWTAuth\Facades\JWTAuth::setToken($token);
            }
            Auth::guard('admin')->logout();
        } catch (\Exception $e) {
            // Token could not be parsed or already invalidated
        }

        if ($request->hasSession()) {
            $request->session()->forget('admin_id');
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect('/admin')->withoutCookie('admin_token');
    }
}