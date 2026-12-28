<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AdAccountConnectionSource implements JsonSerializable
{
    private static AdAccountConnectionSource $CONNECT;
    private static AdAccountConnectionSource $PARTNER;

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

    public static function CONNECT(): AdAccountConnectionSource
    {
        if (!isset(self::$CONNECT)) {
            self::$CONNECT = new AdAccountConnectionSource('connect');
        }
        return self::$CONNECT;
    }
    public static function PARTNER(): AdAccountConnectionSource
    {
        if (!isset(self::$PARTNER)) {
            self::$PARTNER = new AdAccountConnectionSource('partner');
        }
        return self::$PARTNER;
    }
}
