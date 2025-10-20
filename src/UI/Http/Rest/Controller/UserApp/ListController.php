<?php

declare(strict_types=1);

namespace App\UI\Http\Rest\Controller\UserApp;

use App\Domain\Enum\UserAppRoles;
use App\Domain\Repository\UserAppRepositoryInterface;
use App\UI\Http\Rest\Controller\RestController;
use App\UI\Http\Rest\Response\UserApp\UserAppResponseFactory;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted(UserAppRoles::ROLE_ADMIN->name)]
final class ListController extends RestController
{
    #[Route('users')]
    public function users(UserAppResponseFactory $userAppResponseFactory, UserAppRepositoryInterface $userAppRepository): JsonResponse
    {
        $users = $userAppRepository->findAll();
        $usersDto = $userAppResponseFactory->fromEntities($users);

        return $this->json($usersDto);
    }
}
