<?php

namespace Revenexx\Enums;

use JsonSerializable;

class IncludeEnum implements JsonSerializable
{
    private static IncludeEnum $DEFINITION;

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

    public static function DEFINITION(): IncludeEnum
    {
        if (!isset(self::$DEFINITION)) {
            self::$DEFINITION = new IncludeEnum('definition');
        }
        return self::$DEFINITION;
    }
}
