<?php

namespace Revenexx\Enums;

use JsonSerializable;

class Direction implements JsonSerializable
{
    private static Direction $ASC;
    private static Direction $DESC;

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

    public static function ASC(): Direction
    {
        if (!isset(self::$ASC)) {
            self::$ASC = new Direction('asc');
        }
        return self::$ASC;
    }
    public static function DESC(): Direction
    {
        if (!isset(self::$DESC)) {
            self::$DESC = new Direction('desc');
        }
        return self::$DESC;
    }
}
