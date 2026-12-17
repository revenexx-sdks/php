<?php

namespace Revenexx\Enums;

use JsonSerializable;

class Vocabulary implements JsonSerializable
{
    private static Vocabulary $LOSTREASONS;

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

    public static function LOSTREASONS(): Vocabulary
    {
        if (!isset(self::$LOSTREASONS)) {
            self::$LOSTREASONS = new Vocabulary('lost_reasons');
        }
        return self::$LOSTREASONS;
    }
}
