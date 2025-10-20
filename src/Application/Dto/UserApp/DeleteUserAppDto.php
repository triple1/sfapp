<?php

declare(strict_types=1);

namespace App\Application\Dto\UserApp;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class DeleteUserAppDto
{
    public function __construct(
        #[Assert\NotBlank(message: 'ID is required.')]
        #[Assert\Positive(message: 'ID must be a positive integer.')]
        public int $id,
    ) {
    }
}
