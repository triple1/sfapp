<?php

declare(strict_types=1);

namespace App\Application\UseCase\UserApp;

use App\Application\Dto\UserApp\UpdateUserAppDto;
use App\Domain\Entity\UserApp;
use App\Domain\Repository\UserAppRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final readonly class UpdateUserAppUseCase
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher,
        private EntityManagerInterface $manager,
        private UserAppRepositoryInterface $userAppRepository)
    {
    }

    public function update(UpdateUserAppDto $userAppDto): UserApp
    {
        $user = $this->userAppRepository->findById($userAppDto->id);
        if (!$user) {
            throw new NotFoundHttpException(\sprintf('User with id %d not found', $userAppDto->id));
        }

        $isUpdated = false;

        if ($userAppDto->password) {
            $hashedPassword = $this->passwordHasher->hashPassword($user, $userAppDto->password);
            $user->setPassword($hashedPassword);
            $isUpdated = true;
        }

        if ($userAppDto->email) {
            $user->setEmail($userAppDto->email);
            $isUpdated = true;
        }

        if ($userAppDto->roles) {
            $user->setRoles($userAppDto->roles);
            $isUpdated = true;
        }

        if ($userAppDto->status) {
            $user->setStatus($userAppDto->status);
            $isUpdated = true;
        }

        if ($isUpdated) {
            $user->setUpdatedAt(new \DateTimeImmutable());
        }

        $this->manager->flush();

        return $user;
    }
}
