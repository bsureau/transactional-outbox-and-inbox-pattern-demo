<?php

declare(strict_types=1);

namespace App\Auth\Command\Infrastructure\Repository;

use App\Auth\Command\Domain\Entity\User;
use App\Auth\Command\Domain\Exception\InvalidEmailAddressException;
use App\Auth\Command\Domain\Exception\InvalidUserIdException;
use App\Auth\Command\Domain\Repository\UserRepository;
use App\Auth\Command\Domain\ValueObject\EmailAddress;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception;

final readonly class SqlUserRepository implements UserRepository
{
    public function __construct(
        private Connection $connection,
    ) {
    }

    /**
     * @throws InvalidUserIdException
     * @throws InvalidEmailAddressException
     * @throws Exception
     */
    public function get(EmailAddress $email): ?User
    {
        $result = $this->connection
            ->fetchAssociative(
                'SELECT * 
                        FROM auth.user 
                        WHERE email = :email',
                [
                    'email' => (string) $email,
                ]
            );

        if (false === $result) {
            return null;
        }

        return User::fromData($result);
    }

    /**
     * @throws Exception
     */
    public function save(User $user): void
    {
        $this->connection
            ->executeStatement(
                'INSERT INTO auth.user (id, email, password) 
                      VALUES (:id, :email, :password)',
                [
                    'id' => (string) $user->id(),
                    'email' => (string) $user->email(),
                    'password' => (string) $user->passwordHash(),
                ]
            );
    }
}
