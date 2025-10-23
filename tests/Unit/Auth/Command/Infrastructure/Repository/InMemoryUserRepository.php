<?php

declare(strict_types=1);

namespace App\Tests\Unit\Auth\Command\Infrastructure\Repository;

use App\Auth\Command\Domain\Entity\User;
use App\Auth\Command\Domain\Repository\UserRepository;
use App\Auth\Command\Domain\ValueObject\EmailAddress;

final class InMemoryUserRepository implements UserRepository
{
    /**
     * @var User[]
     */
    private array $users = [];

    public function save(User $user): void
    {
        $this->users[] = $user;
    }

    public function get(EmailAddress $email): ?User
    {
        return \array_find(
            $this->users,
            fn (User $user) => (string) $user->email() === (string) $email,
        );
    }

    /**
     * @return User[]
     */
    public function users(): array
    {
        return $this->users;
    }
}
