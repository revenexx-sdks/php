<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MatchEnum implements JsonSerializable
{
    private static MatchEnum $EXACT;
    private static MatchEnum $PREFIX;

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

    public static function EXACT(): MatchEnum
    {
        if (!isset(self::$EXACT)) {
            self::$EXACT = new MatchEnum('exact');
        }
        return self::$EXACT;
    }
    public static function PREFIX(): MatchEnum
    {
        if (!isset(self::$PREFIX)) {
            self::$PREFIX = new MatchEnum('prefix');
        }
        return self::$PREFIX;
    }
}
