<?php

declare(strict_types=1);

namespace App\Application\UseCase\UserApp;

use App\Application\Dto\UserApp\DeleteUserAppDto;
use App\Domain\Repository\UserAppRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final readonly class DeleteUserAppUseCase
{
    public function __construct(
        private EntityManagerInterface $manager,
        private UserAppRepositoryInterface $userAppRepository)
    {
    }

    public function delete(DeleteUserAppDto $userAppDto, ?string $authUserEmail = null): void
    {
        $user = $this->userAppRepository->findById($userAppDto->id);
        if (!$user) {
            throw new NotFoundHttpException(\sprintf('User with id %d not found', $userAppDto->id));
        }

        if ($authUserEmail && $user->getUserIdentifier() === $authUserEmail) {
            throw new ConflictHttpException('You can not delete yourself');
        }

        $this->manager->remove($user);
        $this->manager->flush();
    }
}
