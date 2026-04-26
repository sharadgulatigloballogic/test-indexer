<?php

declare(strict_types=1);

namespace TestProject\Services;

use TestProject\Models\User;
use DateTime;

class UserService
{
    private array $users = [];
    private int $nextId = 1;
    private LoggerService $logger;

    public function __construct(LoggerService $logger)
    {
        $this->logger = $logger;
        $this->initializeTestData();
    }

    private function initializeTestData(): void
    {
        $testUsers = [
            ['admin', 'admin@example.com', 'Administrator', new DateTime('-2 years')],
            ['john_doe', 'john@example.com', 'John Doe', new DateTime('-6 months')],
            ['jane_smith', 'jane@example.com', 'Jane Smith', new DateTime('-3 months')],
            ['old_user', 'old@example.com', 'Old User', new DateTime('-18 months'), false],
        ];

        foreach ($testUsers as $userData) {
            $user = new User(
                $this->nextId++,
                $userData[0],
                $userData[1],
                $userData[2],
                $userData[3],
                $userData[4] ?? true
            );
            $this->users[$user->getId()] = $user;
        }

        $this->logger->info('Initialized test data with ' . count($this->users) . ' users');
    }

    public function getAllUsers(): array
    {
        return array_values($this->users);
    }

    public function getActiveUsers(): array
    {
        return array_values(array_filter(
            $this->users,
            fn(User $user) => $user->isActive()
        ));
    }

    public function getActiveUsersCreatedInLastYear(): array
    {
        return array_values(array_filter(
            $this->users,
            fn(User $user) => $user->isActive() && $user->isCreatedWithinLastYear()
        ));
    }

    public function getUserById(int $id): ?User
    {
        return $this->users[$id] ?? null;
    }

    public function getUserByUsername(string $username): ?User
    {
        foreach ($this->users as $user) {
            if ($user->getUsername() === $username) {
                return $user;
            }
        }
        return null;
    }

    public function createUser(string $username, string $email, string $fullName): User
    {
        $user = new User(++$this->nextId, $username, $email, $fullName);
        $this->users[$this->nextId - 1] = $user;
        
        $this->logger->info('Created new user', [
            'id' => $user->getId(),
            'username' => $username
        ]);
        
        return $user;
    }

    public function updateUser(int $id, array $data): ?User
    {
        $user = $this->getUserById($id);
        if (!$user) {
            return null;
        }

        if (isset($data['username'])) {
            $user->setUsername($data['username']);
        }
        if (isset($data['email'])) {
            $user->setEmail($data['email']);
        }
        if (isset($data['fullName'])) {
            $user->setFullName($data['fullName']);
        }
        if (isset($data['active'])) {
            $user->setActive((bool) $data['active']);
        }

        $this->logger->info('Updated user', ['id' => $id]);
        return $user;
    }

    public function deleteUser(int $id): bool
    {
        if (isset($this->users[$id])) {
            unset($this->users[$id]);
            $this->logger->info('Deleted user', ['id' => $id]);
            return true;
        }
        return false;
    }

    public function activateUser(int $id): bool
    {
        $user = $this->getUserById($id);
        if ($user) {
            $user->setActive(true);
            $this->logger->info('Activated user', ['id' => $id]);
            return true;
        }
        return false;
    }

    public function deactivateUser(int $id): bool
    {
        $user = $this->getUserById($id);
        if ($user) {
            $user->setActive(false);
            $this->logger->info('Deactivated user', ['id' => $id]);
            return true;
        }
        return false;
    }
}