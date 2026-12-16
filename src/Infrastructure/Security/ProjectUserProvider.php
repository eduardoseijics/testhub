<?php

namespace App\Infrastructure\Security;

use App\Domain\User\Repository\UserRepositoryInterface;
use App\Domain\User\ValueObject\Email;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

/** @implements UserProviderInterface<AuthenticatedUser> */
final class ProjectUserProvider implements UserProviderInterface
{
    public function __construct(private readonly UserRepositoryInterface $users)
    {
    }

    public function loadUserByIdentifier(string $identifier): AuthenticatedUser
    {
        try {
            $email = Email::from($identifier);
        } catch (\InvalidArgumentException) {
            throw new UserNotFoundException();
        }

        $user = $this->users->findByEmail($email);

        if ($user === null || !$user->status()->isActive()) {
            throw new UserNotFoundException();
        }

        return new AuthenticatedUser($user->id(), $user->hashedPassword());
    }

    public function refreshUser(UserInterface $user): UserInterface
    {
        throw new UnsupportedUserException('Project API authentication is stateless.');
    }

    public function supportsClass(string $class): bool
    {
        return $class === AuthenticatedUser::class;
    }
}
