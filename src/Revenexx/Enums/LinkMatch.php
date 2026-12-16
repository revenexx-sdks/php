<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LinkMatch implements JsonSerializable
{
    private static LinkMatch $EXACT;
    private static LinkMatch $PREFIX;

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

    public static function EXACT(): LinkMatch
    {
        if (!isset(self::$EXACT)) {
            self::$EXACT = new LinkMatch('exact');
        }
        return self::$EXACT;
    }
    public static function PREFIX(): LinkMatch
    {
        if (!isset(self::$PREFIX)) {
            self::$PREFIX = new LinkMatch('prefix');
        }
        return self::$PREFIX;
    }
}
