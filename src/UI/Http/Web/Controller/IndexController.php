<?php

declare(strict_types=1);

namespace App\UI\Http\Web\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class IndexController extends AbstractController
{
    #[Route('/')]
    public function index(): JsonResponse
    {
        return new JsonResponse(['web']);
    }
}
