<?php

/**
 * Authentication Controller
 * Handles user registration and login
 */

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /**
     * Register a new user
     * POST /api/register
     */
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

    /**
     * Login user
     * POST /api/login
     */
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

        // Generate JWT token
        $payload = [
            'user_id' => $user['id'],
            'email' => $user['email'],
            'name' => $user['name']
        ];

        $token = JWT::generate($payload);
        $expiry = Config::get('JWT_EXPIRY', 3600);

        Response::success([
            'token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => $expiry,
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email']
            ]
        ], 'Login successful');
    }

    /**
     * Get current user profile
     * GET /api/me
     */
    public function me($request) {
        $userId = $request['user']['user_id'];
        
        $user = $this->userModel->findById($userId);

        if (!$user) {
            Response::notFound('User not found');
        }

        Response::success($user, 'User profile retrieved');
    }
}