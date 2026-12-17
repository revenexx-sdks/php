<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MaterialShareStatus implements JsonSerializable
{
    private static MaterialShareStatus $ACTIVE;
    private static MaterialShareStatus $EXPIRED;
    private static MaterialShareStatus $REVOKED;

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

    public static function ACTIVE(): MaterialShareStatus
    {
        if (!isset(self::$ACTIVE)) {
            self::$ACTIVE = new MaterialShareStatus('active');
        }
        return self::$ACTIVE;
    }
    public static function EXPIRED(): MaterialShareStatus
    {
        if (!isset(self::$EXPIRED)) {
            self::$EXPIRED = new MaterialShareStatus('expired');
        }
        return self::$EXPIRED;
    }
    public static function REVOKED(): MaterialShareStatus
    {
        if (!isset(self::$REVOKED)) {
            self::$REVOKED = new MaterialShareStatus('revoked');
        }
        return self::$REVOKED;
    }
}
