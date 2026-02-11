<?php

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function register($request) {
        $data = $request['body'];

        // Validation
        $errors = [];

        if (empty($data['name'])) {
            $errors['name'] = 'Name is required';
        }

        if (empty($data['email'])) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        }

        if (empty($data['password'])) {
            $errors['password'] = 'Password is required';
        } elseif (strlen($data['password']) < 6) {
            $errors['password'] = 'Password must be at least 6 characters';
        }

        if (!empty($errors)) {
            Response::validationError($errors);
        }

        // Check if email already exists
        $existingUser = $this->userModel->findByEmail($data['email']);
        if ($existingUser) {
            Response::error('Email already registered', 409);
        }

        // Create user
        $user = $this->userModel->create(
            $data['name'],
            $data['email'],
            $data['password']
        );

        if (!$user) {
            Response::error('Failed to create user', 500);
        }

        Response::success($user, 'User registered successfully', 201);
    }

    public function login($request) {
        $data = $request['body'];

        // Validation
        $errors = [];

        if (empty($data['email'])) {
            $errors['email'] = 'Email is required';
        }

        if (empty($data['password'])) {
            $errors['password'] = 'Password is required';
        }

        if (!empty($errors)) {
            Response::validationError($errors);
        }

        // Find user by email
        $user = $this->userModel->findByEmail($data['email']);

        if (!$user) {
            Response::error('Invalid credentials', 401);
        }

        // Verify password
        if (!$this->userModel->verifyPassword($data['password'], $user['password'])) {
            Response::error('Invalid credentials', 401);
        }

   
        // $payload = [
        //     'user_id' => $user['id'],
        //     'email' => $user['email'],
        //     'name' => $user['name']
        // ];

        // $token = JWT::generate($payload);
        // $expiry = Config::get('JWT_EXPIRY', 3600);

        // Response::success([
        //     'token' => $token,
        //     'token_type' => 'Bearer',
        //     'expires_in' => $expiry,
        //     'user' => [
        //         'id' => $user['id'],
        //         'name' => $user['name'],
        //         'email' => $user['email']
        //     ]
        // ], 'Login successful');
        // 🔥 Invalidate old tokens (important)
$this->userModel->incrementTokenVersion($user['id']);
$tokenVersion = $this->userModel->getTokenVersion($user['id']);

// 🔥 Create Access Token Payload
$payload = [
    'user_id' => $user['id'],
    'email' => $user['email'],
    'name' => $user['name'],
    'token_version' => $tokenVersion
];

$accessToken = JWT::generate($payload);
$expiry = Config::get('JWT_EXPIRY', 900); // 15 minutes recommended

// 🔥 Generate Refresh Token
$refreshToken = bin2hex(random_bytes(64));
$hashedRefreshToken = hash('sha256', $refreshToken);

// 🔥 Delete old refresh tokens (optional but recommended)
$this->userModel->deleteRefreshTokens($user['id']);

// 🔥 Store new refresh token
$this->userModel->storeRefreshToken($user['id'], $hashedRefreshToken);

// 🔥 Set HTTP Only Cookie
setcookie(
    "refresh_token",
    $refreshToken,
    time() + (7 * 24 * 60 * 60), // 7 days
    "/",
    "",
    false,
    true // HTTP Only
);

// 🔥 Response
Response::success([
    'token' => $accessToken,
    'token_type' => 'Bearer',
    'expires_in' => $expiry,
    'user' => [
        'id' => $user['id'],
        'name' => $user['name'],
        'email' => $user['email']
    ]
], 'Login successful');

    }

    public function refresh($request) {

    if (!isset($_COOKIE['refresh_token'])) {
        Response::unauthorized('Refresh token missing');
    }

    $refreshToken = $_COOKIE['refresh_token'];
    $hashedToken = hash('sha256', $refreshToken);

    $tokenData = $this->userModel->findRefreshToken($hashedToken);

    if (!$tokenData) {
        Response::unauthorized('Invalid refresh token');
    }

    // Check expiration
    if (strtotime($tokenData['expires_at']) < time()) {
        Response::unauthorized('Refresh token expired');
    }

    $user = $this->userModel->findById($tokenData['user_id']);

    if (!$user) {
        Response::unauthorized('User not found');
    }

    $tokenVersion = $this->userModel->getTokenVersion($user['id']);

    $payload = [
        'user_id' => $user['id'],
        'email' => $user['email'],
        'name' => $user['name'],
        'token_version' => $tokenVersion
    ];

    $newAccessToken = JWT::generate($payload);

    Response::success([
        'token' => $newAccessToken,
        'token_type' => 'Bearer',
        'expires_in' => Config::get('JWT_EXPIRY')
    ], 'Token refreshed');
}


    public function me($request) {
        $userId = $request['user']['user_id'];
        
        $user = $this->userModel->findById($userId);

        if (!$user) {
            Response::notFound('User not found');
        }

        Response::success($user, 'User profile retrieved');
    }
}