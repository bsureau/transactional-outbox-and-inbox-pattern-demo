<?php

declare(strict_types=1);

namespace App\Auth\Command\Domain\Service;

use App\Auth\Command\Domain\ValueObject\Password;
use App\Auth\Command\Domain\ValueObject\PasswordHash;

interface PasswordHasher
{
    public function hash(Password $password): PasswordHash;
    public function verify(Password $password, PasswordHash $hash): bool;
}
