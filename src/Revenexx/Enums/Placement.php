<?php

namespace Revenexx\Enums;

use JsonSerializable;

class Placement implements JsonSerializable
{
    private static Placement $AUTO;
    private static Placement $TOP;
    private static Placement $BOTTOM;
    private static Placement $LEFT;
    private static Placement $RIGHT;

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

    public static function AUTO(): Placement
    {
        if (!isset(self::$AUTO)) {
            self::$AUTO = new Placement('auto');
        }
        return self::$AUTO;
    }
    public static function TOP(): Placement
    {
        if (!isset(self::$TOP)) {
            self::$TOP = new Placement('top');
        }
        return self::$TOP;
    }
    public static function BOTTOM(): Placement
    {
        if (!isset(self::$BOTTOM)) {
            self::$BOTTOM = new Placement('bottom');
        }
        return self::$BOTTOM;
    }
    public static function LEFT(): Placement
    {
        if (!isset(self::$LEFT)) {
            self::$LEFT = new Placement('left');
        }
        return self::$LEFT;
    }
    public static function RIGHT(): Placement
    {
        if (!isset(self::$RIGHT)) {
            self::$RIGHT = new Placement('right');
        }
        return self::$RIGHT;
    }
}
