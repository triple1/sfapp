<?php

declare(strict_types=1);

namespace App\Application\UseCase\UserApp;

use App\Domain\Entity\UserApp;
use App\Domain\Repository\UserAppRepositoryInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final readonly class FindUserAppUseCase
{
    public function __construct(
        private UserAppRepositoryInterface $userAppRepository)
    {
    }

    public function findById(int $id): ?UserApp
    {
        $user = $this->userAppRepository->findById($id);
        if (!$user) {
            throw new NotFoundHttpException(\sprintf('User with id %d not found', $id));
        }

        return $user;
    }
}
