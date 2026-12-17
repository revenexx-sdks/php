<?php

namespace Revenexx\Enums;

use JsonSerializable;

class Change implements JsonSerializable
{
    private static Change $NEW;
    private static Change $CHANGED;
    private static Change $DROPPED;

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

    public static function NEW(): Change
    {
        if (!isset(self::$NEW)) {
            self::$NEW = new Change('new');
        }
        return self::$NEW;
    }
    public static function CHANGED(): Change
    {
        if (!isset(self::$CHANGED)) {
            self::$CHANGED = new Change('changed');
        }
        return self::$CHANGED;
    }
    public static function DROPPED(): Change
    {
        if (!isset(self::$DROPPED)) {
            self::$DROPPED = new Change('dropped');
        }
        return self::$DROPPED;
    }
}
