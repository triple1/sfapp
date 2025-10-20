<?php

declare(strict_types=1);

namespace App\Application\Dto\UserApp;

use App\Domain\Enum\UserAppRoles;
use App\Domain\Enum\UserAppStatus;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UpdateUserAppDto
{
    /**
     * @param string[]|null $roles
     */
    public function __construct(
        #[Assert\NotBlank(message: 'ID is required.')]
        #[Assert\Positive(message: 'ID must be a positive integer.')]
        public int $id,

        #[Assert\Email(message: 'Email is required.')]
        public ?string $email = null,

        #[Assert\Regex(
            pattern: '/^(?=.*[A-Z])(?=.*\d).{5,}$/',
            message: 'Password must be at least 5 characters long and contain at least one uppercase letter and one digit.'
        )]
        public ?string $password = null,

        #[Assert\Type('array')]
        #[Assert\All([
            new Assert\Choice([
                'callback' => [UserAppRoles::class, 'getValues'],
                'message' => 'Invalid role: {{ value }}',
            ]),
        ])]
        public ?array $roles = null,

        #[Assert\Type('string')]
        #[Assert\Choice([
            'callback' => [UserAppStatus::class, 'getValues'],
            'message' => 'Invalid status: {{ value }}',
        ])]
        public ?string $status = null,
    ) {
    }
}
