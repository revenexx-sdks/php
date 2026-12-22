<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpMyGetActing implements JsonSerializable
{
    private static HelpMyGetActing $_0;
    private static HelpMyGetActing $_1;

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

    public static function _0(): HelpMyGetActing
    {
        if (!isset(self::$_0)) {
            self::$_0 = new HelpMyGetActing('0');
        }
        return self::$_0;
    }
    public static function _1(): HelpMyGetActing
    {
        if (!isset(self::$_1)) {
            self::$_1 = new HelpMyGetActing('1');
        }
        return self::$_1;
    }
}
