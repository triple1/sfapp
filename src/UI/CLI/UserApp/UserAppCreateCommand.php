<?php

declare(strict_types=1);

namespace App\UI\CLI\UserApp;

use App\Application\Dto\UserApp\CreateUserAppDto;
use App\Application\UseCase\UserApp\CreateUserAppUseCase;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:userapp:create', description: 'Create a new userapp with email and password')]
class UserAppCreateCommand
{
    public function __construct(private readonly CreateUserAppUseCase $createUserAppUseCase)
    {
    }

    public function __invoke(SymfonyStyle $io): int
    {
        $email = $io->ask('Email', 'admin@gmail.com');
        $password = $io->ask('Password', 'admin123');
        $role = $io->ask('Password', 'ROLE_ADMIN');

        $user = $this->createUserAppUseCase->create(new CreateUserAppDto($email, $password, [$role]));

        $io->success(\sprintf('User created. Id: %d', $user->getId()));

        return Command::SUCCESS;
    }
}
