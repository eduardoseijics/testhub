<?php

namespace App\Domain\User\ValueObject;

use App\Domain\User\Exception\InvalidUserProfileException;
use App\Shared\Domain\ValueObject\ValueObjectInterface;

final readonly class UserProfile implements ValueObjectInterface
{
  public function __construct(private string $value)
  {
    if (mb_strlen($value, 'UTF-8') > 50) {
      throw new InvalidUserProfileException('Profile must not exceed 50 characters');
    }
  }

  public function value(): string
  {
    return $this->value;
  }

  public static function from(string $value): self
  {
    return new self($value);
  }

  public function equals(ValueObjectInterface $other): bool
  {
    return $other instanceof self && $this->value === $other->value();
  }
}
