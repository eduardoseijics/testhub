<?php

namespace App\Infrastructure\Persistence\Doctrine\User\Type;

use App\Domain\User\ValueObject\Email;

final class UserEmailType extends UserValueType
{
    protected const TYPE_NAME = 'user_email';
    protected const VALUE_CLASS = Email::class;
}
