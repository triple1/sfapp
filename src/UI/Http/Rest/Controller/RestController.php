<?php

declare(strict_types=1);

namespace App\UI\Http\Rest\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;

abstract class RestController extends AbstractController
{
    public function noContent(): Response
    {
        return new Response(null, Response::HTTP_NO_CONTENT);
    }
}
