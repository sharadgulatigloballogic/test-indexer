<?php

declare(strict_types=1);

namespace TestProject\Controllers;

use TestProject\Services\UserService;
use TestProject\Services\LoggerService;

class UserController
{
    private UserService $userService;
    private LoggerService $logger;

    public function __construct(LoggerService $logger)
    {
        $this->logger = $logger;
        $this->userService = new UserService($logger);
    }

    public function getAllUsers(): void
    {
        try {
            $users = $this->userService->getAllUsers();
            $this->sendJsonResponse($users);
        } catch (Exception $e) {
            $this->handleError($e, 'Failed to get all users');
        }
    }

    public function getActiveUsers(): void
    {
        try {
            $users = $this->userService->getActiveUsers();
            $this->sendJsonResponse($users);
        } catch (Exception $e) {
            $this->handleError($e, 'Failed to get active users');
        }
    }

    public function getActiveUsersFromLastYear(): void
    {
        try {
            $users = $this->userService->getActiveUsersCreatedInLastYear();
            $this->sendJsonResponse($users);
        } catch (Exception $e) {
            $this->handleError($e, 'Failed to get active users from last year');
        }
    }

    public function getUserById(int $id): void
    {
        try {
            $user = $this->userService->getUserById($id);
            if ($user) {
                $this->sendJsonResponse($user);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'User not found']);
            }
        } catch (Exception $e) {
            $this->handleError($e, 'Failed to get user by ID');
        }
    }

    public function createUser(): void
    {
        try {
            $data = $this->getJsonInput();
            
            if (!$this->validateUserData($data)) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid user data']);
                return;
            }

            $user = $this->userService->createUser(
                $data['username'],
                $data['email'],
                $data['fullName']
            );

            http_response_code(201);
            $this->sendJsonResponse($user);
        } catch (Exception $e) {
            $this->handleError($e, 'Failed to create user');
        }
    }

    public function updateUser(int $id): void
    {
        try {
            $data = $this->getJsonInput();
            
            $user = $this->userService->updateUser($id, $data);
            if ($user) {
                $this->sendJsonResponse($user);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'User not found']);
            }
        } catch (Exception $e) {
            $this->handleError($e, 'Failed to update user');
        }
    }

    public function deleteUser(int $id): void
    {
        try {
            $success = $this->userService->deleteUser($id);
            if ($success) {
                http_response_code(204);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'User not found']);
            }
        } catch (Exception $e) {
            $this->handleError($e, 'Failed to delete user');
        }
    }

    private function getJsonInput(): array
    {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid JSON']);
            exit;
        }
        
        return $data ?? [];
    }

    private function validateUserData(array $data): bool
    {
        return isset($data['username']) && 
               isset($data['email']) && 
               isset($data['fullName']) &&
               !empty($data['username']) &&
               !empty($data['email']) &&
               !empty($data['fullName']) &&
               filter_var($data['email'], FILTER_VALIDATE_EMAIL);
    }

    private function sendJsonResponse($data): void
    {
        header('Content-Type: application/json');
        echo json_encode($data);
    }

    private function handleError(Exception $e, string $message): void
    {
        $this->logger->error($message, ['exception' => $e->getMessage()]);
        http_response_code(500);
        echo json_encode(['error' => 'Internal server error']);
    }
}