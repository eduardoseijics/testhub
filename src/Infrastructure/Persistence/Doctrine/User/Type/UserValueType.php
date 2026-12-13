<?php

namespace App\Infrastructure\Persistence\Doctrine\User\Type;

use App\Shared\Domain\ValueObject\ValueObjectInterface;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\StringType;

abstract class UserValueType extends StringType
{
    protected const TYPE_NAME = '';
    protected const VALUE_CLASS = '';

    public function getName(): string
    {
        return static::TYPE_NAME;
    }

    public function convertToDatabaseValue($value, AbstractPlatform $platform): ?string
    {
        return $value instanceof ValueObjectInterface ? $value->value() : $value;
    }

    public function convertToPHPValue($value, AbstractPlatform $platform): ?ValueObjectInterface
    {
        if ($value === null || $value instanceof ValueObjectInterface) {
            return $value;
        }

        $class = static::VALUE_CLASS;

        return $class::from($value);
    }
}
