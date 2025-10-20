<?php

declare(strict_types=1);

namespace App\Infrastructure\Kafka\Consumer\UserApp;

use App\Application\Contract\UserAppLog\UserAppLogConsumerInterface;
use App\Infrastructure\Kafka\Consumer\KafkaConsumerService;
use RdKafka\Exception;

final readonly class UserAppLogConsumer implements UserAppLogConsumerInterface
{
    public function __construct(private KafkaConsumerService $kafkaConsumerService)
    {
    }

    /**
     * @throws Exception
     */
    public function consume(): void
    {
        $this->kafkaConsumerService->consume(self::TOPIC_NAME, function (string $data) {
            echo $data."\r\n";
        });
    }
}
