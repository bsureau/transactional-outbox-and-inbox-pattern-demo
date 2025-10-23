<?php

declare(strict_types=1);

namespace App\Shared\Command\Infrastructure\Symfony\Listener\Exception;

use App\Shared\Command\Infrastructure\Symfony\Listener\Exception\Handler\ExceptionHandlerRegistry;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\Messenger\Exception\HandlerFailedException;

#[AsEventListener(event: 'kernel.exception', method: '__invoke')]
final readonly class ExceptionListener
{
    public function __construct(
        private ExceptionHandlerRegistry $exceptionHandlerRegistry,
        private LoggerInterface $logger,
    ) {
    }

    public function __invoke(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable() instanceof HandlerFailedException
            ? $event->getThrowable()->getPrevious()
            : $event->getThrowable();

        $this->handleException(
            $exception,
            $event,
        );
    }

    private function handleException(?\Throwable $exception, ExceptionEvent $event): void
    {
        $this->logger->error(
            $exception->getMessage(),
            [
                'exception' => $exception,
            ]
        );

        foreach ($this->exceptionHandlerRegistry as $handler) {
            if ($handler->supports($exception)) {
                $event->setResponse(
                    $handler->handle($exception)
                );

                return;
            }
        }

        $event->setResponse(
            new JsonResponse(
                [
                    'status' => 'error',
                    'data' => null,
                    'error' => [
                        'code' => 'internal_error',
                        'message' => 'something went wrong.',
                    ],
                ],
                Response::HTTP_INTERNAL_SERVER_ERROR,
            )
        );
    }
}
