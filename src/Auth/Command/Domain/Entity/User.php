<?php

declare(strict_types=1);

namespace App\Auth\Command\Domain\Entity;

use App\Auth\Command\Domain\Event\UserCreated;
use App\Auth\Command\Domain\Exception\InvalidEmailAddressException;
use App\Auth\Command\Domain\Exception\InvalidUserIdException;
use App\Auth\Command\Domain\ValueObject\EmailAddress;
use App\Auth\Command\Domain\ValueObject\PasswordHash;
use App\Auth\Command\Domain\ValueObject\UserId;
use App\Shared\Command\Domain\Entity\AggregateRoot;

final class User extends AggregateRoot
{
    private function __construct(
        private readonly UserId $id,
        private readonly EmailAddress $email,
        private readonly PasswordHash $passwordHash,
    ) {
    }

    public function id(): UserId
    {
        return $this->id;
    }

    public function email(): EmailAddress
    {
        return $this->email;
    }

    public function passwordHash(): PasswordHash
    {
        return $this->passwordHash;
    }

    public static function create(
        UserId $userId,
        EmailAddress $email,
        PasswordHash $passwordHash,
    ): User {
        $user = new User($userId, $email, $passwordHash);
        $user->addEvent(new UserCreated($user->email));

        return $user;
    }

    /**
     * @throws InvalidUserIdException
     * @throws InvalidEmailAddressException
     */
    public static function fromData(array $data): User
    {
        return new User(
            new UserId($data['id']),
            new EmailAddress($data['email']),
            new PasswordHash($data['password']),
        );
    }
}
