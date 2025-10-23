<?php

declare(strict_types=1);

namespace App\Auth\Command\Infrastructure\Symfony\Listener\Exception\Handler;

use App\Auth\Command\Domain\Exception\InvalidEmailAddressException;
use App\Shared\Command\Infrastructure\Symfony\Listener\Exception\Handler\ExceptionHandler;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final readonly class InvalidEmailAddressExceptionHandler implements ExceptionHandler
{
    public function __construct(
        private LoggerInterface $logger,
    ) {
    }

    public function supports(\Throwable $exception): bool
    {
        return $exception instanceof InvalidEmailAddressException;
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
                    'code' => 'invalid_email_address',
                    'message' => $exception->getMessage(),
                ],
            ],
            Response::HTTP_BAD_REQUEST,
        );
    }
}
