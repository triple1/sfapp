<?php

declare(strict_types=1);

namespace App\UI\Http\Rest\Response\UserApp;

use App\Domain\Entity\UserApp;

final class ListUsersResponse
{
    /**
     * @param UserApp[] $users
     */
    public function __construct(public readonly array $users)
    {
    }
}
