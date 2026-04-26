<?php

declare(strict_types=1);

namespace TestProject\Tests;

use PHPUnit\Framework\TestCase;
use TestProject\Services\UserService;
use TestProject\Services\LoggerService;
use TestProject\Models\User;

class UserServiceTest extends TestCase
{
    private UserService $userService;

    protected function setUp(): void
    {
        $logger = new LoggerService();
        $this->userService = new UserService($logger);
    }

    public function testGetAllUsers(): void
    {
        $users = $this->userService->getAllUsers();
        $this->assertIsArray($users);
        $this->assertGreaterThan(0, count($users));
        $this->assertInstanceOf(User::class, $users[0]);
    }

    public function testGetActiveUsers(): void
    {
        $users = $this->userService->getActiveUsers();
        $this->assertIsArray($users);
        
        foreach ($users as $user) {
            $this->assertInstanceOf(User::class, $user);
            $this->assertTrue($user->isActive());
        }
    }

    public function testGetActiveUsersCreatedInLastYear(): void
    {
        $users = $this->userService->getActiveUsersCreatedInLastYear();
        $this->assertIsArray($users);
        
        foreach ($users as $user) {
            $this->assertInstanceOf(User::class, $user);
            $this->assertTrue($user->isActive());
            $this->assertTrue($user->isCreatedWithinLastYear());
        }
    }

    public function testCreateUser(): void
    {
        $username = 'test_user';
        $email = 'test@example.com';
        $fullName = 'Test User';
        
        $user = $this->userService->createUser($username, $email, $fullName);
        
        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals($username, $user->getUsername());
        $this->assertEquals($email, $user->getEmail());
        $this->assertEquals($fullName, $user->getFullName());
        $this->assertTrue($user->isActive());
        $this->assertTrue($user->isCreatedWithinLastYear());
    }

    public function testGetUserById(): void
    {
        $user = $this->userService->getUserById(1);
        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals(1, $user->getId());
    }

    public function testGetUserByIdNotFound(): void
    {
        $user = $this->userService->getUserById(999);
        $this->assertNull($user);
    }

    public function testUpdateUser(): void
    {
        $newEmail = 'updated@example.com';
        $updatedUser = $this->userService->updateUser(1, ['email' => $newEmail]);
        
        $this->assertInstanceOf(User::class, $updatedUser);
        $this->assertEquals($newEmail, $updatedUser->getEmail());
    }

    public function testActivateAndDeactivateUser(): void
    {
        $userId = 1;
        
        // Deactivate
        $result = $this->userService->deactivateUser($userId);
        $this->assertTrue($result);
        
        $user = $this->userService->getUserById($userId);
        $this->assertFalse($user->isActive());
        
        // Activate
        $result = $this->userService->activateUser($userId);
        $this->assertTrue($result);
        
        $user = $this->userService->getUserById($userId);
        $this->assertTrue($user->isActive());
    }
}