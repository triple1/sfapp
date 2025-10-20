<?php

declare(strict_types=1);

namespace App\UI\Http\Rest\Controller\UserApp;

use App\Domain\Enum\UserAppRoles;
use App\UI\Http\Rest\Controller\RestController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted(UserAppRoles::ROLE_ADMIN->name)]
final class RolesController extends RestController
{
    #[Route('roles', methods: [Request::METHOD_GET])]
    public function users(): JsonResponse
    {
        return $this->json(UserAppRoles::getValues());
    }
}
