<?php

declare(strict_types=1);
declare(ticks=1);

namespace App\Infrastructure\Kafka\Consumer;

use RdKafka\Conf;
use RdKafka\Exception;
use RdKafka\KafkaConsumer;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

final class KafkaConsumerService
{
    private bool $running = true;
    private KafkaConsumer $consumer;

    public function __construct(
        #[Autowire('%env(KAFKA_BROKERS)%')] string $brokerList,
        #[Autowire('%env(KAFKA_GROUP_ID)%')] string $groupId,
    ) {
        pcntl_signal(\SIGTERM, [$this, 'shutdown']);
        pcntl_signal(\SIGINT, [$this, 'shutdown']);

        $conf = new Conf();
        $conf->set('group.id', $groupId);
        $conf->set('metadata.broker.list', $brokerList);
        $conf->set('auto.offset.reset', 'earliest');
        $conf->set('enable.auto.commit', 'false');

        $this->consumer = new KafkaConsumer($conf);
    }

    /**
     * @throws Exception
     */
    public function consume(string $topicName, callable $handler): void
    {
        $this->consumer->subscribe([$topicName]);

        while ($this->running) {
            $msg = $this->consumer->consume(1000);

            if (\RD_KAFKA_RESP_ERR_NO_ERROR === $msg->err) {
                $handler($msg->payload);
                $this->consumer->commit($msg);
            }
        }

        $this->consumer->unsubscribe();
        $this->consumer->close();
    }

    public function shutdown(): void
    {
        $this->running = false;
    }
}
