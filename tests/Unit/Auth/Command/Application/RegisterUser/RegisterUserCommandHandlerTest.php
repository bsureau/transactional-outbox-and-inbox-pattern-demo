<?php

declare(strict_types=1);

namespace App\Tests\Unit\Auth\Command\Application\RegisterUser;

use App\Auth\Command\Application\RegisterUser\RegisterUserCommand;
use App\Auth\Command\Application\RegisterUser\RegisterUserCommandHandler;
use App\Auth\Command\Domain\Exception\EmailAlreadyInUseException;
use App\Auth\Command\Domain\Exception\InvalidEmailAddressException;
use App\Auth\Command\Domain\Exception\InvalidPasswordException;
use App\Auth\Command\Domain\Exception\InvalidUserIdException;
use App\Auth\Command\Infrastructure\Service\BcryptPasswordHasher;
use App\Tests\Unit\Auth\Command\Infrastructure\Repository\InMemoryOutboxRepository;
use App\Tests\Unit\Auth\Command\Infrastructure\Repository\InMemoryUserRepository;
use PHPUnit\Framework\TestCase;

final class RegisterUserCommandHandlerTest extends TestCase
{
    private RegisterUserCommandHandler $registerUserCommandHandler;
    private InMemoryUserRepository $userRepository;
    private InMemoryOutboxRepository $outboxRepository;

    protected function setUp(): void
    {
        parent::setUp();
        $passwordHasher = new BcryptPasswordHasher();
        $this->userRepository = new InMemoryUserRepository();
        $this->outboxRepository = new InMemoryOutboxRepository();

        $this->registerUserCommandHandler = new RegisterUserCommandHandler(
            $passwordHasher,
            $this->userRepository,
            $this->outboxRepository,
        );
    }


    /**
     * @throws InvalidEmailAddressException
     * @throws EmailAlreadyInUseException
     * @throws InvalidPasswordException
     * @throws InvalidUserIdException
     */
    public function test_it_stores_user_in_database(): void
    {
        // GIVEN
        $registerUserCommand = new RegisterUserCommand(
            'bob@example.com',
            '@Sr0ngP4sSw0rd!',
        );

        // WHEN
        ($this->registerUserCommandHandler)($registerUserCommand);

        // THEN
        $this->assertEquals(
            'bob@example.com',
            $this->userRepository->users()[0]->email()
        );
    }

    /**
     * @throws InvalidEmailAddressException
     * @throws EmailAlreadyInUseException
     * @throws InvalidPasswordException
     * @throws InvalidUserIdException
     */
    public function test_it_stores_user_in_database_with_password_hashed(): void
    {
        // GIVEN
        $registerUserCommand = new RegisterUserCommand(
            'bob@example.com',
            '@Sr0ngP4sSw0rd!',
        );

        // WHEN
        ($this->registerUserCommandHandler)($registerUserCommand);

        // THEN
        $this->assertTrue(
            \password_verify(
                '@Sr0ngP4sSw0rd!',
                (string) $this->userRepository->users()[0]->passwordHash()
            )
        );
    }

    /**
     * @throws InvalidEmailAddressException
     * @throws EmailAlreadyInUseException
     * @throws InvalidPasswordException
     * @throws InvalidUserIdException
     */
    public function test_it_stores_user_created_event_in_database(): void
    {
        // GIVEN
        $registerUserCommand = new RegisterUserCommand(
            'bob@example.com',
            '@Sr0ngP4sSw0rd!',
        );

        // WHEN
        ($this->registerUserCommandHandler)($registerUserCommand);

        // THEN
        $this->assertCount(
            1,
            $this->outboxRepository->messages()
        );
    }

    /**
     * @throws InvalidEmailAddressException
     * @throws EmailAlreadyInUseException
     * @throws InvalidPasswordException
     * @throws InvalidUserIdException
     */
    public function test_it_throws_exception_when_email_already_exists(): void
    {
        // GIVEN
        $registerUserCommand = new RegisterUserCommand(
            'bob@example.com',
            '@Sr0ngP4sSw0rd!',
        );
        ($this->registerUserCommandHandler)($registerUserCommand);

        // WHEN/THEN
        $this->expectException(EmailAlreadyInUseException::class);
        ($this->registerUserCommandHandler)($registerUserCommand);
    }

    /**
     * @throws InvalidEmailAddressException
     * @throws EmailAlreadyInUseException
     * @throws InvalidPasswordException
     * @throws InvalidUserIdException
     */
    public function test_it_throws_exception_when_email_is_invalid(): void
    {
        // GIVEN
        $registerUserCommand = new RegisterUserCommand(
            'an_invalid_email.com',
            '@Sr0ngP4sSw0rd!',
        );

        // WHEN/THEN
        $this->expectException(InvalidEmailAddressException::class);
        ($this->registerUserCommandHandler)($registerUserCommand);
    }

    /**
     * @throws InvalidEmailAddressException
     * @throws EmailAlreadyInUseException
     * @throws InvalidPasswordException
     * @throws InvalidUserIdException
     */
    public function test_it_throws_exception_when_password_is_invalid(): void
    {
        // GIVEN
        $registerUserCommand = new RegisterUserCommand(
            'bob@example.com',
            'azerty',
        );

        // WHEN/THEN
        $this->expectException(InvalidPasswordException::class);
        ($this->registerUserCommandHandler)($registerUserCommand);
    }
}
