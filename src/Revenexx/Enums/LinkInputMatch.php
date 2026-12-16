<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LinkInputMatch implements JsonSerializable
{
    private static LinkInputMatch $EXACT;
    private static LinkInputMatch $PREFIX;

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

    public static function EXACT(): LinkInputMatch
    {
        if (!isset(self::$EXACT)) {
            self::$EXACT = new LinkInputMatch('exact');
        }
        return self::$EXACT;
    }
    public static function PREFIX(): LinkInputMatch
    {
        if (!isset(self::$PREFIX)) {
            self::$PREFIX = new LinkInputMatch('prefix');
        }
        return self::$PREFIX;
    }
}
