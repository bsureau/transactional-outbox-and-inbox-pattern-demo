<?php

declare(strict_types=1);

namespace App\Auth\Command\Application\RegisterUser;

use App\Auth\Command\Domain\Entity\User;
use App\Auth\Command\Domain\Exception\EmailAlreadyInUseException;
use App\Auth\Command\Domain\Exception\InvalidEmailAddressException;
use App\Auth\Command\Domain\Exception\InvalidPasswordException;
use App\Auth\Command\Domain\Exception\InvalidUserIdException;
use App\Auth\Command\Domain\Repository\UserRepository;
use App\Auth\Command\Domain\Service\PasswordHasher;
use App\Auth\Command\Domain\ValueObject\EmailAddress;
use App\Auth\Command\Domain\ValueObject\Password;
use App\Auth\Command\Domain\ValueObject\PasswordHash;
use App\Auth\Command\Domain\ValueObject\UserId;
use App\Shared\Command\Domain\Entity\OutboxMessage;
use App\Shared\Command\Domain\Exception\InvalidMessageIdException;
use App\Shared\Command\Domain\Exception\InvalidMessagePayloadException;
use App\Shared\Command\Domain\Repository\OutboxRepository;
use App\Shared\Command\Domain\ValueObject\MessageId;
use App\Shared\Command\Domain\ValueObject\MessagePayload;
use App\Shared\Command\Domain\ValueObject\MessageStatus;
use App\Shared\Command\Domain\ValueObject\MessageType;
use Ramsey\Uuid\Uuid;

final readonly class RegisterUserCommandHandler
{
    public function __construct(
        private PasswordHasher   $passwordHasher,
        private UserRepository   $userRepository,
        private OutboxRepository $storedEventRepository,
    ) {
    }

    /**
     * @throws InvalidEmailAddressException
     * @throws EmailAlreadyInUseException
     * @throws InvalidUserIdException
     * @throws InvalidMessageIdException
     * @throws InvalidMessagePayloadException
     * @throws InvalidPasswordException
     */
    public function __invoke(RegisterUserCommand $registerUserCommand): void
    {
        $email = new EmailAddress($registerUserCommand->email);
        $this->verifyEmailNotInUse($email);

        $password = new Password($registerUserCommand->password);
        $passwordHash = $this->hashPassword($password);

        $user = $this->registerUser($email, $passwordHash);

        $this->saveUserRegistrationEvent($user);
    }

    /**
     * @throws EmailAlreadyInUseException
     */
    private function verifyEmailNotInUse(EmailAddress $email): void
    {
        $user = $this->userRepository->get($email);

        if (null !== $user) {
            throw new EmailAlreadyInUseException($email);
        }
    }

    private function hashPassword(Password $password): PasswordHash
    {
        return $this->passwordHasher->hash($password);
    }

    /**
     * @throws InvalidUserIdException
     */
    private function registerUser(EmailAddress $email, PasswordHash $passwordHash): User
    {
        $user = User::create(
            new UserId(
                (Uuid::uuid4())->toString(),
            ),
            $email,
            $passwordHash,
        );

        $this->userRepository->save($user);

        return $user;
    }

    /**
     * @throws InvalidMessageIdException
     * @throws InvalidMessagePayloadException
     */
    private function saveUserRegistrationEvent(User $user): void
    {
        $events = $user->pullEvents();

        foreach ($events as $event) {
            $this->storedEventRepository->save(
                new OutboxMessage(
                    new MessageId(Uuid::uuid4()->toString()),
                    MessageType::USER_CREATED,
                    new \DateTimeImmutable(),
                    new MessagePayload(\json_encode($event)),
                    MessageStatus::PENDING,
                )
            );
        }
    }
}
