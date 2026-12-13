<?php

namespace App\Infrastructure\Persistence\Doctrine\User\Type;

use App\Domain\User\ValueObject\UserProfile;

final class UserProfileType extends UserValueType
{
    protected const TYPE_NAME = 'user_profile';
    protected const VALUE_CLASS = UserProfile::class;
}
