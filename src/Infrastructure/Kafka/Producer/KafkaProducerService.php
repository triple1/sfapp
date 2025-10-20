<?php

declare(strict_types=1);

namespace App\Infrastructure\Kafka\Producer;

use RdKafka\Conf;
use RdKafka\Producer;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

final class KafkaProducerService
{
    private Producer $producer;

    public function __construct(#[Autowire('%env(KAFKA_BROKERS)%')] string $brokerList)
    {
        $conf = new Conf();
        $this->producer = new Producer($conf);
        $this->producer->addBrokers($brokerList);
    }

    public function send(string $topicName, string $message): void
    {
        $topic = $this->producer->newTopic($topicName);
        $topic->produce(\RD_KAFKA_PARTITION_UA, 0, $message);
        $this->producer->poll(0);

        while ($this->producer->getOutQLen() > 0) {
            $this->producer->poll(50);
        }
    }
}
