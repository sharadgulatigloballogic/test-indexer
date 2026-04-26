<?php

declare(strict_types=1);

namespace TestProject\Models;

use DateTime;
use JsonSerializable;

class User implements JsonSerializable
{
    private int $id;
    private string $username;
    private string $email;
    private string $fullName;
    private DateTime $createdAt;
    private bool $active;

    public function __construct(
        int $id,
        string $username,
        string $email,
        string $fullName,
        ?DateTime $createdAt = null,
        bool $active = true
    ) {
        $this->id = $id;
        $this->username = $username;
        $this->email = $email;
        $this->fullName = $fullName;
        $this->createdAt = $createdAt ?? new DateTime();
        $this->active = $active;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function setUsername(string $username): void
    {
        $this->username = $username;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getFullName(): string
    {
        return $this->fullName;
    }

    public function setFullName(string $fullName): void
    {
        $this->fullName = $fullName;
    }

    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): void
    {
        $this->active = $active;
    }

    public function isCreatedWithinLastYear(): bool
    {
        $oneYearAgo = new DateTime('-1 year');
        return $this->createdAt > $oneYearAgo;
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'email' => $this->email,
            'fullName' => $this->fullName,
            'createdAt' => $this->createdAt->format('Y-m-d H:i:s'),
            'active' => $this->active
        ];
    }

    public function toArray(): array
    {
        return $this->jsonSerialize();
    }
}