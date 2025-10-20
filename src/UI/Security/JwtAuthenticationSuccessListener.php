<?php

declare(strict_types=1);

namespace App\UI\Security;

use App\Domain\Entity\UserApp;
use Lexik\Bundle\JWTAuthenticationBundle\Event\AuthenticationSuccessEvent;
final class JwtAuthenticationSuccessListener
{
    public function onAuthenticationSuccess(AuthenticationSuccessEvent $event): void
    {
        $data = $event->getData();
        $user = $event->getUser();

        $data['email'] = $user->getUserIdentifier();

        if ($user instanceof UserApp) {
            $data['roles'] = $user->getRoles();
            $data['id'] = $user->getId();
        }

        $event->setData($data);
    }
}
