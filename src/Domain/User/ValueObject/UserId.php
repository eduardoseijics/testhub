<?php

namespace App\Domain\User\ValueObject;

use App\Shared\Domain\ValueObject\UuidValueObject;

final class UserId extends UuidValueObject
{
  public function __toString(): string
  {
    return $this->value();
  }
}
