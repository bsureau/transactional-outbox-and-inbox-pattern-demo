<?php

declare(strict_types=1);

namespace App\Auth\Command\Domain\Repository;

use App\Auth\Command\Domain\Entity\User;
use App\Auth\Command\Domain\ValueObject\EmailAddress;

interface UserRepository
{
    public function get(EmailAddress $email): ?User;
    public function save(User $user): void;
}
