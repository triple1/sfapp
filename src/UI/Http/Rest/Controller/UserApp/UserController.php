<?php

declare(strict_types=1);

namespace App\UI\Http\Rest\Controller\UserApp;

use App\Application\UseCase\UserApp\FindUserAppUseCase;
use App\Domain\Enum\UserAppRoles;
use App\UI\Http\Rest\Controller\RestController;
use App\UI\Http\Rest\Response\UserApp\UserAppResponseFactory;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted(UserAppRoles::ROLE_ADMIN->name)]
final class UserController extends RestController
{
    public function __construct(private readonly FindUserAppUseCase $findUserAppUseCase)
    {
    }

    #[Route('user/{id}', requirements: ['id' => '\d+'], methods: [Request::METHOD_GET])]
    public function getUserApp(int $id, UserAppResponseFactory $userAppResponseFactory): JsonResponse
    {
        $user = $this->findUserAppUseCase->findById($id);
        return $this->json($userAppResponseFactory->fromEntity($user));
    }
}
