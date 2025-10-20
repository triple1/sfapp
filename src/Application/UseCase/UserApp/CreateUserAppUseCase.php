<?php

declare(strict_types=1);

namespace App\Application\UseCase\UserApp;

use App\Application\Dto\UserApp\CreateUserAppDto;
use App\Application\Exception\UserApp\UserAppEmailAlreadyExistsException;
use App\Domain\Entity\UserApp;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final readonly class CreateUserAppUseCase
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher,
        private EntityManagerInterface $manager)
    {
    }

    public function create(CreateUserAppDto $userAppDto): UserApp
    {
        $user = new UserApp();
        $hashedPassword = $this->passwordHasher->hashPassword($user, $userAppDto->password);
        $user->setEmail($userAppDto->email);
        $user->setRoles($userAppDto->roles);
        $user->setPassword($hashedPassword);
        $user->setStatus($userAppDto->status);
        $user->setUpdatedAt(new \DateTimeImmutable());

        $this->manager->persist($user);

        try {
            $this->manager->flush();
        } catch (UniqueConstraintViolationException $exception) {
            throw new UserAppEmailAlreadyExistsException(\sprintf('User app with email "%s" already exists.', $userAppDto->email));
        }

        return $user;
    }
}
