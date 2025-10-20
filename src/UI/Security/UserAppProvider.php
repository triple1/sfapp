<?php

declare(strict_types=1);

namespace App\UI\Security;

use App\Domain\Entity\UserApp;
use App\Domain\Enum\UserAppStatus;
use App\Domain\Repository\UserAppRepositoryInterface;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

/**
 * @implements UserProviderInterface<UserApp>
 */
#[AutoconfigureTag('security.user_provider')]
final readonly class UserAppProvider implements UserProviderInterface
{
    public function __construct(private UserAppRepositoryInterface $userAppRepository)
    {
    }

    public function loadUserByIdentifier(string $identifier): UserInterface
    {
        $user = $this->userAppRepository->findByEmail($identifier);
        if (!$user) {
            throw new NotFoundHttpException(\sprintf('User with email "%s" not found.', $identifier));
        }

        if (UserAppStatus::STATUS_ACTIVE->value !== $user->getStatus()) {
            throw new AccessDeniedHttpException(\sprintf('User with email "%s" is not active.', $identifier));
        }

        return $user;
    }

    public function refreshUser(UserInterface $user): UserInterface
    {
        if (!$user instanceof UserApp) {
            throw new \InvalidArgumentException(\sprintf('Expected instance of %s, got %s', UserApp::class, $user::class));
        }

        $refreshedUser = $this->userAppRepository->findById($user->getId());

        if (!$refreshedUser) {
            throw new NotFoundHttpException('User could not be refreshed.');
        }

        if (UserAppStatus::STATUS_ACTIVE->value !== $user->getStatus()) {
            throw new AccessDeniedHttpException(\sprintf('User with email "%s" is not active.', $identifier));
        }

        return $refreshedUser;
    }

    public function supportsClass(string $class): bool
    {
        return UserApp::class === $class || is_subclass_of($class, UserApp::class);
    }
}
