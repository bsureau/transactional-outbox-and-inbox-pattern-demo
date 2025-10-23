<?php

declare(strict_types=1);

namespace App\Shared\Command\Infrastructure\Symfony\Listener\Exception\Handler;

use Symfony\Component\HttpFoundation\Response;

interface ExceptionHandler
{
    public function supports(\Throwable $exception): bool;
    public function handle(\Throwable $exception): Response;
}
