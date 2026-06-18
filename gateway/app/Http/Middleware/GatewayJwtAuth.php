<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class GatewayJwtAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $token = $request->cookie('jwt_token');

        if (!$token) {
            return redirect()->route('login')->withErrors(['message' => 'Silakan login terlebih dahulu untuk mengakses halaman ini.']);
        }

        try {
            // Verify token with Auth Service
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Accept' => 'application/json',
            ])->post('http://auth-service:8000/api/auth/verify');

            if ($response->failed() || !$response->json('valid')) {
                // Token invalid or expired, clear cookie and redirect
                return redirect()->route('login')
                    ->withCookie(cookie()->forget('jwt_token'))
                    ->withErrors(['message' => 'Sesi Anda telah berakhir. Silakan login kembali.']);
            }

            $user = $response->json('user');
            
            // Check if user has required role
            if (!empty($roles) && !in_array($user['role'], $roles)) {
                return response()->json(['error' => 'Akses ditolak - Anda tidak memiliki izin untuk halaman ini.'], 403);
            }

            // Share authenticated user data with request
            $request->attributes->set('user', $user);
            
            // Share user data with views dynamically
            view()->share('loggedUser', $user);

        } catch (\Exception $e) {
            return redirect()->route('login')->withErrors(['message' => 'Tidak dapat menghubungkan ke Auth Service. Silakan coba lagi nanti.']);
        }

        return $next($request);
    }
}
