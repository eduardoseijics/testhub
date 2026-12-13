<?php

namespace App\Infrastructure\Persistence\Doctrine\User;

use App\Domain\User\Entity\User;
use App\Domain\User\Exception\UserAlreadyExistsException;
use App\Domain\User\Repository\UserRepositoryInterface;
use App\Domain\User\ValueObject\Email;
use App\Domain\User\ValueObject\UserId;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;

final class DoctrineUserRepository implements UserRepositoryInterface
{
  public function __construct(
    private EntityManagerInterface $em,
  ) {}

  public function save(User $user): void
  {
    $this->em->persist($user);

    try {
      $this->em->flush();
    } catch (UniqueConstraintViolationException $exception) {
      $emailExists = $this->em->getConnection()->fetchOne(
        'SELECT 1 FROM users WHERE email = ?',
        [$user->email()->value()],
      ) !== false;

      if (!$emailExists) {
        throw $exception;
      }

      throw new UserAlreadyExistsException('Email already in use', 0, $exception);
    }
  }

  public function findById(UserId $id): ?User
  {
    return $this->em->find(User::class, $id->value());
  }

  public function findByEmail(Email $email): ?User
  {
    return $this->em->getRepository(User::class)
      ->findOneBy(['email' => $email->value()]);
  }

  public function existsByEmail(Email $email): bool
  {
    return $this->findByEmail($email) !== null;
  }

  public function findPaginated(int $limit, int $offset): array
  {
    return $this->em->getRepository(User::class)
      ->findBy([], ['createdAt' => 'DESC'], $limit, $offset);
  }

  public function countAll(): int
  {
    return $this->em->getRepository(User::class)->count([]);
  }
}
