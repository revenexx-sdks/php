<?php

namespace Revenexx\Enums;

use JsonSerializable;

class Advance implements JsonSerializable
{
    private static Advance $NEXT;
    private static Advance $CLICK;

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

    public static function NEXT(): Advance
    {
        if (!isset(self::$NEXT)) {
            self::$NEXT = new Advance('next');
        }
        return self::$NEXT;
    }
    public static function CLICK(): Advance
    {
        if (!isset(self::$CLICK)) {
            self::$CLICK = new Advance('click');
        }
        return self::$CLICK;
    }
}
