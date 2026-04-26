<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use TestProject\Controllers\UserController;
use TestProject\Services\LoggerService;

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

// Initialize services
$logger = new LoggerService();
$userController = new UserController($logger);

// Simple routing
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Remove query string from URI
$path = parse_url($requestUri, PHP_URL_PATH);

// Set headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($method === 'OPTIONS') {
    http_response_code(200);
    exit;
}

try {
    // Route handling
    switch ($path) {
        case '/':
            echo json_encode([
                'message' => 'Welcome to PHP Test Project API',
                'version' => '1.0.0',
                'endpoints' => [
                    'GET /users' => 'Get all users',
                    'GET /users/{id}' => 'Get user by ID',
                    'POST /users' => 'Create new user',
                    'PUT /users/{id}' => 'Update user',
                    'DELETE /users/{id}' => 'Delete user'
                ]
            ]);
            break;

        case '/users':
            if ($method === 'GET') {
                $userController->getAllUsers();
            } elseif ($method === 'POST') {
                $userController->createUser();
            } else {
                http_response_code(405);
                echo json_encode(['error' => 'Method not allowed']);
            }
            break;

        default:
            // Handle /users/{id} pattern
            if (preg_match('/^\/users\/(\d+)$/', $path, $matches)) {
                $userId = (int) $matches[1];
                
                switch ($method) {
                    case 'GET':
                        $userController->getUserById($userId);
                        break;
                    case 'PUT':
                        $userController->updateUser($userId);
                        break;
                    case 'DELETE':
                        $userController->deleteUser($userId);
                        break;
                    default:
                        http_response_code(405);
                        echo json_encode(['error' => 'Method not allowed']);
                }
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Not found']);
            }
            break;
    }
} catch (Exception $e) {
    $logger->error('Unhandled exception: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Internal server error']);
}