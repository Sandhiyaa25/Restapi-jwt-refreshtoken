<?php
class JsonMiddleware {

    public static function handle(array $request): array {

        header('Content-Type: application/json');

        $method = $_SERVER['REQUEST_METHOD'];

        if (in_array($method, ['POST', 'PUT', 'PATCH'])) {

            $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

            if (stripos($contentType, 'application/json') === false) {
                Response::error('Content-Type must be application/json', 400);
                exit;
            }

            $rawInput = file_get_contents('php://input');

            if (empty($rawInput)) {
                Response::error('Request body cannot be empty', 400);
                exit;
            }

            $data = json_decode($rawInput, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Response::error('Invalid JSON: ' . json_last_error_msg(), 400);
                exit;
            }

            $request['body'] = $data;
        } else {
            $request['body'] = [];
        }

        return $request;
    }
}
