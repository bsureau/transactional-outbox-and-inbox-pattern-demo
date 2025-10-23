<?php

declare(strict_types=1);

namespace App\Auth\Command\Infrastructure\Service;

use App\Auth\Command\Domain\Service\PasswordHasher;
use App\Auth\Command\Domain\ValueObject\Password;
use App\Auth\Command\Domain\ValueObject\PasswordHash;

final readonly class BcryptPasswordHasher implements PasswordHasher
{
    public function hash(Password $password): PasswordHash
    {
        $passwordHash = \password_hash(
            (string) $password,
            \PASSWORD_BCRYPT
        );

        return new PasswordHash($passwordHash);
    }

    public function verify(Password $password, PasswordHash $hash): bool
    {
        return \password_verify(
            (string) $password,
            (string) $hash
        );
    }
}
