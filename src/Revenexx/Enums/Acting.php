<?php

namespace Revenexx\Enums;

use JsonSerializable;

class Acting implements JsonSerializable
{
    private static Acting $_0;
    private static Acting $_1;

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

    public static function _0(): Acting
    {
        if (!isset(self::$_0)) {
            self::$_0 = new Acting('0');
        }
        return self::$_0;
    }
    public static function _1(): Acting
    {
        if (!isset(self::$_1)) {
            self::$_1 = new Acting('1');
        }
        return self::$_1;
    }
}
