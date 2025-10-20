<?php

declare(strict_types=1);

namespace App\UI\Http\Rest\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class SecurityController
{
    #[Route(path: 'login', name: 'api_auth', methods: [Request::METHOD_POST])]
    public function login(): JsonResponse
    {
        throw new \LogicException('This method should not be called.');
    }
}
