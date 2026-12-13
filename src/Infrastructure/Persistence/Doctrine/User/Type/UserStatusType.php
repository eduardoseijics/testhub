<?php

namespace App\Infrastructure\Persistence\Doctrine\User\Type;

use App\Domain\User\ValueObject\UserStatus;

final class UserStatusType extends UserValueType
{
    protected const TYPE_NAME = 'user_status';
    protected const VALUE_CLASS = UserStatus::class;
}
