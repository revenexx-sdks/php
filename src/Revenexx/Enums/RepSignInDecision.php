<?php

namespace Revenexx\Enums;

use JsonSerializable;

class RepSignInDecision implements JsonSerializable
{
    private static RepSignInDecision $APPROVE;
    private static RepSignInDecision $DENY;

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

    public static function APPROVE(): RepSignInDecision
    {
        if (!isset(self::$APPROVE)) {
            self::$APPROVE = new RepSignInDecision('approve');
        }
        return self::$APPROVE;
    }
    public static function DENY(): RepSignInDecision
    {
        if (!isset(self::$DENY)) {
            self::$DENY = new RepSignInDecision('deny');
        }
        return self::$DENY;
    }
}
