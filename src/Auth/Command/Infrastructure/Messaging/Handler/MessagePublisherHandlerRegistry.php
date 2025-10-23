<?php

declare(strict_types=1);

namespace App\Auth\Command\Infrastructure\Messaging\Handler;

/** @implements \IteratorAggregate<int, MessagePublisherHandler> */
final readonly class MessagePublisherHandlerRegistry implements \IteratorAggregate
{
    /**
     * @var array<int, MessagePublisherHandler> $handlers
     */
    private array $handlers;

    /** @param iterable<MessagePublisherHandler> $handlers */
    public function __construct(
        iterable $handlers,
    ) {
        $this->handlers = \iterator_to_array($handlers);
    }

    /**
     * @return \Traversable<int, MessagePublisherHandler>
     */
    public function getIterator(): \Traversable
    {
        return new \ArrayIterator($this->handlers);
    }
}
