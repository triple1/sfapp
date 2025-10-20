<?php

declare(strict_types=1);

namespace App\UI\Security;

use App\Domain\Repository\UserAppRepositoryInterface;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Http\AccessToken\AccessTokenHandlerInterface;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;

final readonly class AccessTokenHandler implements AccessTokenHandlerInterface
{
    public function __construct(private UserAppRepositoryInterface $userAppRepository)
    {
    }

    public function getUserBadgeFrom(string $accessToken): UserBadge
    {
        $user = $this->userAppRepository->findByAccessToken($accessToken);
        if (!$user) {
            throw new BadCredentialsException('Invalid credentials.');
        }

        return new UserBadge((string) $user->getId());
    }
}
