<?php

namespace Revenexx\Enums;

use JsonSerializable;

class RepSessionKind implements JsonSerializable
{
    private static RepSessionKind $SIGNIN;
    private static RepSessionKind $AUTHENTICATOR;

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

    public static function SIGNIN(): RepSessionKind
    {
        if (!isset(self::$SIGNIN)) {
            self::$SIGNIN = new RepSessionKind('sign_in');
        }
        return self::$SIGNIN;
    }
    public static function AUTHENTICATOR(): RepSessionKind
    {
        if (!isset(self::$AUTHENTICATOR)) {
            self::$AUTHENTICATOR = new RepSessionKind('authenticator');
        }
        return self::$AUTHENTICATOR;
    }
}
