<?php

declare(strict_types=1);

namespace App\Shared\Command\Infrastructure\Messaging;

use PhpAmqpLib\Channel\AMQPChannel;
use PhpAmqpLib\Connection\AMQPStreamConnection;

final readonly class RabbitMqConnection
{
    private AMQPChannel $channel;

    public function __construct(
        string $rabbitMqHost,
        int $rabbitMqPort,
        string $rabbitMqUser,
        string $rabbitMqPassword,
        string $vhost = '/',
    ) {
        $connection = new AMQPStreamConnection(
            host: $rabbitMqHost,
            port: (string) $rabbitMqPort,
            user: $rabbitMqUser,
            password: $rabbitMqPassword,
            vhost: $vhost,
            read_write_timeout: 60,
            heartbeat: 30
        );

        $this->channel = $connection->channel();
    }

    public function channel(): AMQPChannel
    {
        return $this->channel;
    }
}
