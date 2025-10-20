<?php

declare(strict_types=1);

namespace App\Application\Contract\UserAppLog;

interface UserAppLogConsumerInterface
{
    public const TOPIC_NAME = 'userapp-log';

    public function consume(): void;
}
