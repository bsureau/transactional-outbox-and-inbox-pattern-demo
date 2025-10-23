<?php

declare(strict_types=1);

namespace App\Auth\Command\Infrastructure\Symfony\Listener\Exception\Handler;

use App\Auth\Command\Domain\Exception\EmailAlreadyInUseException;
use App\Shared\Command\Infrastructure\Symfony\Listener\Exception\Handler\ExceptionHandler;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final readonly class EmailAlreadyInUseExceptionHandler implements ExceptionHandler
{
    public function __construct(
        private LoggerInterface $logger,
    ) {
    }

    public function supports(\Throwable $exception): bool
    {
        return $exception instanceof EmailAlreadyInUseException;
    }

    public function handle(\Throwable $exception): Response
    {

        $this->logger->error(
            $exception->getMessage(),
            [
                'exception' => $exception,
            ]
        );

        return new JsonResponse(
            [
                'status' => 'error',
                'data' => null,
                'error' => [
                    'code' => 'email_already_in_use',
                    'message' => $exception->getMessage(),
                ],
            ],
            Response::HTTP_CONFLICT,
        );
    }
}
