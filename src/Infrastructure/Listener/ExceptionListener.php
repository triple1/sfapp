<?php

declare(strict_types=1);

namespace App\Infrastructure\Listener;

use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

final class ExceptionListener
{
    private string $environment;

    public function __construct(ParameterBagInterface $parameterBag)
    {
        $this->environment = (string) $parameterBag->get('kernel.environment');
    }

    #[AsEventListener(event: 'kernel.exception')]
    public function onKernelException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();

        $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR;
        if ($exception instanceof HttpExceptionInterface) {
            $statusCode = $exception->getStatusCode();
        }

        $jsonData = $this->format($exception);
        $event->setResponse(new JsonResponse($jsonData, $statusCode));
    }

    /**
     * @return array<string, mixed>
     */
    private function format(?\Throwable $exception): array
    {
        if (null === $exception) {
            return [];
        }

        $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR;
        if ($exception instanceof HttpExceptionInterface) {
            $statusCode = $exception->getStatusCode();
        }

        $result = [
            'status' => 'error',
            'message' => $exception->getMessage(),
            'code' => $statusCode,
        ];

        if ('dev' === $this->environment) {
            $result['type'] = $exception::class;
            $result['file'] = \sprintf('%s:%d', $exception->getFile(), $exception->getLine());
            $result['trace'] = \array_slice($exception->getTrace(), 0, 10);
        }

        $previous = $exception->getPrevious();
        if (null !== $previous && 'dev' === $this->environment) {
            $result['previous'] = $this->format($previous);
        }

        return $result;
    }
}
