<?php

/**
 * Authentication Middleware
 * Validates JWT tokens and protects routes
 */

class AuthMiddleware {
    /**
     * Handle authentication
     */
    // public static function handle($request) {
    public static function handle(array $request): array{

        // Extract token from Authorization header
        $token = JWT::extractToken();

        if (!$token) {
            Response::unauthorized('No token provided');
            exit;
        }

        // Validate token
        $payload = JWT::validate($token);

        if (!$payload) {
            Response::unauthorized('Invalid or expired token');
            exit;
        }

        // Attach user data to request
        $request['user'] = $payload;

        return $request;
    }
}