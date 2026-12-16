<?php

namespace Revenexx\Enums;

use JsonSerializable;

class Unmatched implements JsonSerializable
{
    private static Unmatched $REJECT;
    private static Unmatched $HISTORY;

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

    public static function REJECT(): Unmatched
    {
        if (!isset(self::$REJECT)) {
            self::$REJECT = new Unmatched('reject');
        }
        return self::$REJECT;
    }
    public static function HISTORY(): Unmatched
    {
        if (!isset(self::$HISTORY)) {
            self::$HISTORY = new Unmatched('history');
        }
        return self::$HISTORY;
    }
}
