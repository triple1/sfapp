<?php

declare(strict_types=1);

namespace App\UI\Http\Rest\Controller;

use App\Domain\Enum\UserAppRoles;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted(UserAppRoles::ROLE_ADMIN->name)]
final class IndexController extends AbstractController
{
    #[Route('/')]
    public function index(): JsonResponse
    {
        // $producerService->send('test-topic', 'Test DATA 2!!!!');

        return $this->json($this->getUser());
    }
}
