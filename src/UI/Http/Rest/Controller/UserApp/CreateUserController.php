<?php

declare(strict_types=1);

namespace App\UI\Http\Rest\Controller\UserApp;

use App\Application\Dto\UserApp\CreateUserAppDto;
use App\Application\UseCase\UserApp\CreateUserAppUseCase;
use App\UI\Http\Rest\Controller\RestController;
use App\UI\Http\Rest\Response\UserApp\UserAppResponseFactory;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final class CreateUserController extends RestController
{
    #[Route('user/create', methods: [Request::METHOD_POST])]
    public function create(
        #[MapRequestPayload]
        CreateUserAppDto $dto,
        CreateUserAppUseCase $createUserAppUseCase,
        UserAppResponseFactory $userAppResponseFactory): JsonResponse
    {
        $user = $createUserAppUseCase->create($dto);

        return $this->json($userAppResponseFactory->fromEntity($user));
    }
}
