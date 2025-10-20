<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\UserApp;

interface UserAppRepositoryInterface
{
    public function findByAccessToken(string $accessToken): ?UserApp;

    /**
     * @return UserApp[]
     */
    public function findAll(): array;

    public function findById(int $id): ?UserApp;

    public function findByEmail(string $email): ?UserApp;
}
