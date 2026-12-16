<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CheckState implements JsonSerializable
{
    private static CheckState $VERIFIED;
    private static CheckState $UNVERIFIED;
    private static CheckState $MISSING;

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

    public static function VERIFIED(): CheckState
    {
        if (!isset(self::$VERIFIED)) {
            self::$VERIFIED = new CheckState('verified');
        }
        return self::$VERIFIED;
    }
    public static function UNVERIFIED(): CheckState
    {
        if (!isset(self::$UNVERIFIED)) {
            self::$UNVERIFIED = new CheckState('unverified');
        }
        return self::$UNVERIFIED;
    }
    public static function MISSING(): CheckState
    {
        if (!isset(self::$MISSING)) {
            self::$MISSING = new CheckState('missing');
        }
        return self::$MISSING;
    }
}
