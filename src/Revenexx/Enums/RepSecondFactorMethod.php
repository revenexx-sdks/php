<?php

namespace Revenexx\Enums;

use JsonSerializable;

class RepSecondFactorMethod implements JsonSerializable
{
    private static RepSecondFactorMethod $APPROVE;
    private static RepSecondFactorMethod $TOTP;
    private static RepSecondFactorMethod $EMAIL;

    private string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public function __toString(): string
    {
        return (string) $this->value;
    }

    public function jsonSerialize(): string
    {
        return $this->value;
    }

    public static function APPROVE(): RepSecondFactorMethod
    {
        if (!isset(self::$APPROVE)) {
            self::$APPROVE = new RepSecondFactorMethod('approve');
        }
        return self::$APPROVE;
    }
    public static function TOTP(): RepSecondFactorMethod
    {
        if (!isset(self::$TOTP)) {
            self::$TOTP = new RepSecondFactorMethod('totp');
        }
        return self::$TOTP;
    }
    public static function EMAIL(): RepSecondFactorMethod
    {
        if (!isset(self::$EMAIL)) {
            self::$EMAIL = new RepSecondFactorMethod('email');
        }
        return self::$EMAIL;
    }
}
