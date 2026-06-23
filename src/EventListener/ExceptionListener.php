<?php

namespace App\EventListener;

use App\Exception\DomainException;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Validator\Exception\ValidationFailedException;

#[AsEventListener(event: KernelEvents::EXCEPTION, priority: 100)]
class ExceptionListener
{
    public function __construct(
        private LoggerInterface $appLogger    // ← injects 'app' channel logger
    ) {}

    public function __invoke(ExceptionEvent $event): void
    {
        $request   = $event->getRequest();
        $exception = $event->getThrowable();
        $path      = $request->getPathInfo();

        // Only handle /api routes, exclude /api/doc
        if (
            !str_starts_with($path, '/api') ||
            str_starts_with($path, '/api/doc')
        ) {
            return;
        }

        // Handle #[MapRequestPayload] validation errors
        if (
            $exception instanceof HttpException &&
            $exception->getPrevious() instanceof ValidationFailedException
        ) {
            $violations = $exception->getPrevious()->getViolations();

            $errors = [];
            foreach ($violations as $violation) {
                $errors[] = [
                    'field'   => $violation->getPropertyPath(),
                    'message' => $violation->getMessage()
                ];
            }

            $this->appLogger->warning('Validation failed', [
                'path'   => $path,
                'errors' => $errors
            ]);

            $event->setResponse(new JsonResponse([
                'status'  => 422,
                'message' => 'Validation failed',
                'errors'  => $errors
            ], 422));

            return;
        }

        // Handle DomainException
        if ($exception instanceof DomainException) {
            $this->appLogger->warning('Domain exception', [
                'path'    => $path,
                'message' => $exception->getMessage(),
                'code'    => $exception->getCode()
            ]);

            $event->setResponse(new JsonResponse([
                'status'  => $exception->getCode(),
                'message' => $exception->getMessage()
            ], $exception->getCode()));

            return;
        }

        // Handle HTTP exceptions
        if ($exception instanceof HttpException) {
            $this->appLogger->warning('HTTP exception', [
                'path'    => $path,
                'message' => $exception->getMessage(),
                'code'    => $exception->getStatusCode()
            ]);

            $event->setResponse(new JsonResponse([
                'status'  => $exception->getStatusCode(),
                'message' => $exception->getMessage()
            ], $exception->getStatusCode()));

            return;
        }

        // Log unexpected exceptions with full trace
        $this->appLogger->error('Unexpected exception', [
            'path'      => $path,
            'message'   => $exception->getMessage(),
            'exception' => $exception->getTraceAsString()
        ]);

        $event->setResponse(new JsonResponse([
            'status'  => 500,
            'message' => 'An unexpected error occurred'
        ], 500));
    }
}