<?php
class AuthMiddleware {

    public static function handle(array $request): array {

        $token = JWT::extractToken();

        if (!$token) {
            Response::unauthorized('No token provided');
            exit;
        }

        $result = JWT::validate($token);

        if (!$result['status']) {
            Response::unauthorized($result['message']);
            exit;
        }

        $payload = $result['data'];

        // 🔥 Verify user still exists
        $userModel = new User();
        $user = $userModel->findById($payload['user_id']);

        if (!$user) {
            Response::unauthorized('User not found');
            exit;
        }

        // 🔥 Check token version
        $currentVersion = $userModel->getTokenVersion($payload['user_id']);

        if (!isset($payload['token_version']) ||
            $payload['token_version'] != $currentVersion) {

            Response::unauthorized('Token invalidated');
            exit;
        }

        $request['user'] = $payload;

        return $request;
    }
}
