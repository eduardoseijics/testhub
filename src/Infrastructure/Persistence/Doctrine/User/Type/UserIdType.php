<?php

namespace App\Infrastructure\Persistence\Doctrine\User\Type;

use App\Domain\User\ValueObject\UserId;

final class UserIdType extends UserValueType
{
    protected const TYPE_NAME = 'user_id';
    protected const VALUE_CLASS = UserId::class;
}
