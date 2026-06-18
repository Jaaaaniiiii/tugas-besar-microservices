<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Symfony\Component\HttpFoundation\Response;

class JwtRoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        try {
            // Statelessly extract payload from JWT
            $payload = JWTAuth::parseToken()->getPayload();
            $role = $payload->get('role');
            $name = $payload->get('name');
            $email = $payload->get('email');
            $sub = $payload->get('sub');

            if (!$role) {
                return response()->json(['error' => 'Role not found in token'], 401);
            }

            // Check if user has one of the required roles
            if (!in_array($role, $roles)) {
                return response()->json(['error' => 'Forbidden - Insufficient permissions'], 403);
            }

            // Bind user details to request for controller access
            $user = (object)[
                'id' => $sub,
                'name' => $name,
                'email' => $email,
                'role' => $role
            ];
            $request->attributes->set('authenticated_user', $user);

        } catch (\PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException $e) {
            return response()->json(['error' => 'Token has expired'], 401);
        } catch (\PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException $e) {
            return response()->json(['error' => 'Token is invalid'], 401);
        } catch (\PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException $e) {
            return response()->json(['error' => 'Token not provided'], 401);
        }

        return $next($request);
    }
}
