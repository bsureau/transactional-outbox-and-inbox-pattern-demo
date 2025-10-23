<?php

declare(strict_types=1);

namespace App\Shared\Command\Infrastructure\Symfony\Listener\Exception\Handler;

/** @implements \IteratorAggregate<int, ExceptionHandler> */
final readonly class ExceptionHandlerRegistry implements \IteratorAggregate
{
    /**
     * @var array<int, ExceptionHandler> $handlers
     */
    private array $handlers;

    /** @param iterable<ExceptionHandler> $handlers */
    public function __construct(
        iterable $handlers,
    ) {
        $this->handlers = \iterator_to_array($handlers);
    }

    /**
     * @return \Traversable<int, ExceptionHandler>
     */
    public function getIterator(): \Traversable
    {
        return new \ArrayIterator($this->handlers);
    }
}
