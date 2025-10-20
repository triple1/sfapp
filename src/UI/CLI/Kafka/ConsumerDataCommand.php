<?php

declare(strict_types=1);

namespace App\UI\CLI\Kafka;

use App\Application\Contract\UserAppLog\UserAppLogConsumerInterface;
use RdKafka\Exception;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:kafka:consume', description: 'Consume data from Kafka broker')]
final readonly class ConsumerDataCommand
{
    public function __construct(private UserAppLogConsumerInterface $userAppLogConsumer)
    {
    }

    /**
     * @throws Exception
     */
    public function __invoke(SymfonyStyle $io): int
    {
        $io->writeln('Starting receive data...');
        $this->userAppLogConsumer->consume();

        return Command::SUCCESS;
    }
}
