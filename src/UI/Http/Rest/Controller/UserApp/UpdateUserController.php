<?php

declare(strict_types=1);

namespace App\UI\Http\Rest\Controller\UserApp;

use App\Application\Dto\UserApp\UpdateUserAppDto;
use App\Application\UseCase\UserApp\UpdateUserAppUseCase;
use App\UI\Http\Rest\Controller\RestController;
use App\UI\Http\Rest\Response\UserApp\UserAppResponseFactory;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final class UpdateUserController extends RestController
{
    #[Route('user/update', methods: [Request::METHOD_PUT])]
    public function update(
        #[MapRequestPayload]
        UpdateUserAppDto $dto,
        UpdateUserAppUseCase $updateUserAppUseCase,
        UserAppResponseFactory $userAppResponseFactory): JsonResponse
    {
        $user = $updateUserAppUseCase->update($dto);

        return $this->json($userAppResponseFactory->fromEntity($user));
    }
}
