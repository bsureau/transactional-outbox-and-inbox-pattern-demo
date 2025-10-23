<?php

declare(strict_types=1);

namespace App\Auth\Command\Ui\Http\RegisterUser;

final readonly class RegisterUserPayload
{
    public function __construct(
        public string $email,
        public string $password,
    ) {
    }
}
