<?php

namespace App\Infrastructure\Persistence\Doctrine\User\Type;

use App\Domain\User\ValueObject\UserName;

final class UserNameType extends UserValueType
{
    protected const TYPE_NAME = 'user_name';
    protected const VALUE_CLASS = UserName::class;
}
