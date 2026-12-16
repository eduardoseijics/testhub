<?php

namespace App\Infrastructure\Security;

use App\Domain\User\ValueObject\UserId;
use Symfony\Component\DependencyInjection\Attribute\Exclude;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[Exclude]
final class AuthenticatedUser implements UserInterface, PasswordAuthenticatedUserInterface
{
    public function __construct(
        private readonly UserId $id,
        #[\SensitiveParameter] private readonly string $passwordHash,
    ) {
    }

    public function id(): UserId
    {
        return $this->id;
    }

    public function getUserIdentifier(): string
    {
        return $this->id->value();
    }

    public function getPassword(): string
    {
        return $this->passwordHash;
    }

    public function getRoles(): array
    {
        return ['ROLE_USER'];
    }

    public function eraseCredentials(): void
    {
    }
}
