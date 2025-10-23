<?php

declare(strict_types=1);

namespace App\Shared\Command\Domain\Repository;

use App\Shared\Command\Domain\Entity\OutboxMessage;
use App\Shared\Command\Domain\ValueObject\QueryLimit;

interface OutboxRepository
{
    public function save(OutboxMessage $message): void;

    /** @return OutboxMessage[] */
    public function findAllPending(QueryLimit $limit): array;
}
