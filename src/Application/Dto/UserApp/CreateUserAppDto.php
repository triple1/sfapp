<?php

declare(strict_types=1);

namespace App\Application\Dto\UserApp;

use App\Domain\Enum\UserAppRoles;
use App\Domain\Enum\UserAppStatus;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateUserAppDto
{
    /**
     * @param string[] $roles
     */
    public function __construct(
        #[Assert\NotBlank()]
        #[Assert\Email()]
        public string $email,

        #[Assert\NotBlank()]
        #[Assert\Regex(
            pattern: '/^(?=.*[A-Z])(?=.*\d).{5,}$/',
            message: 'Password must be at least 5 characters long and contain at least one uppercase letter and one digit.'
        )]
        public string $password,

        #[Assert\NotBlank()]
        #[Assert\Type('array')]
        #[Assert\All([
            new Assert\Choice([
                'callback' => [UserAppRoles::class, 'getValues'],
                'message' => 'Invalid role: {{ value }}',
            ]),
        ])]
        public array $roles,

        #[Assert\NotBlank()]
        #[Assert\Type('string')]
        #[Assert\Choice([
            'callback' => [UserAppStatus::class, 'getValues'],
            'message' => 'Invalid status: {{ value }}',
        ])]
        public string $status = UserAppStatus::STATUS_ACTIVE->value,
    ) {
    }
}
