<?php

declare(strict_types=1);

namespace App\Shared\Command\Domain\Exception;

use App\Shared\Command\Domain\ValueObject\QueryLimit;

final class InvalidLimitException extends \Exception
{
    public function __construct(QueryLimit $limit)
    {
        parent::__construct(
            \sprintf(
                'Invalid limit "%s". Must be between %s and %s.',
                $limit->toInt(),
                QueryLimit::MIN_LIMIT,
                QueryLimit::MAX_LIMIT,
            )
        );
    }
}
