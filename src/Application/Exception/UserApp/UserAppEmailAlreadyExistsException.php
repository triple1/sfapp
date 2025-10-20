<?php

declare(strict_types=1);

namespace App\Application\Exception\UserApp;

use App\Application\Exception\AppExceptionInterface;

final class UserAppEmailAlreadyExistsException extends \DomainException implements AppExceptionInterface
{
}
