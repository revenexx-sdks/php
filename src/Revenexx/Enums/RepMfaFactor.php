<?php

namespace Revenexx\Enums;

use JsonSerializable;

class RepMfaFactor implements JsonSerializable
{
    private static RepMfaFactor $EMAIL;
    private static RepMfaFactor $TOTP;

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

    public static function EMAIL(): RepMfaFactor
    {
        if (!isset(self::$EMAIL)) {
            self::$EMAIL = new RepMfaFactor('email');
        }
        return self::$EMAIL;
    }
    public static function TOTP(): RepMfaFactor
    {
        if (!isset(self::$TOTP)) {
            self::$TOTP = new RepMfaFactor('totp');
        }
        return self::$TOTP;
    }
}
