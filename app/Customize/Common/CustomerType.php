<?php

declare(strict_types=1);

namespace Customize\Common;

final class CustomerType
{
    public const INDIVIDUAL = 'individual';
    public const SME = 'sme';

    /**
     * @return string[]
     */
    public static function values(): array
    {
        return [
            self::INDIVIDUAL,
            self::SME,
        ];
    }

    public static function isValid(?string $value): bool
    {
        return in_array($value, self::values(), true);
    }
}

