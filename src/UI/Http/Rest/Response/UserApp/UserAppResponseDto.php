<?php

declare(strict_types=1);

namespace App\UI\Http\Rest\Response\UserApp;

final class UserAppResponseDto
{
    /**
     * @param string[] $roles
     */
    public function __construct(public readonly int $id,
        public readonly string $email,
        public readonly string $status,
        public readonly array $roles,
        public readonly \DateTimeImmutable $createdAt,
        public readonly \DateTimeImmutable $updatedAt)
    {
    }
}
