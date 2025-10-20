<?php

declare(strict_types=1);

namespace App\UI\Http\Rest\Controller\UserApp;

use App\Application\Dto\UserApp\DeleteUserAppDto;
use App\Application\UseCase\UserApp\DeleteUserAppUseCase;
use App\UI\Http\Rest\Controller\RestController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\Routing\Attribute\Route;

final class DeleteUserController extends RestController
{
    #[Route('user/delete', methods: [Request::METHOD_DELETE])]
    public function create(
        #[MapRequestPayload]
        DeleteUserAppDto $dto,
        DeleteUserAppUseCase $deleteUserAppUseCase): Response
    {
        $authUser = $this->getUser();
        if ($authUser) {
            $deleteUserAppUseCase->delete($dto, $authUser->getUserIdentifier());

            return $this->noContent();
        }

        throw new AccessDeniedHttpException('Auth user not found');
    }
}
