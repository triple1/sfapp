<?php

declare(strict_types=1);

namespace App\UI\Http\Rest\Response\UserApp;

use App\Domain\Entity\UserApp;

final class UserAppResponseFactory
{
    public function fromEntity(UserApp $entity): UserAppResponseDto
    {
        return new UserAppResponseDto(
            (int) $entity->getId(),
            $entity->getUserIdentifier(),
            $entity->getStatus(),
            $entity->getRoles(),
            $entity->getCreatedAt(),
            $entity->getUpdatedAt(),
        );
    }

    /**
     * @param UserApp[] $users
     *
     * @return UserAppResponseDto[]
     */
    public function fromEntities(array $users): array
    {
        return array_map([$this, 'fromEntity'], $users);
    }
}
