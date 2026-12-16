<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CategoryProductSource implements JsonSerializable
{
    private static CategoryProductSource $MANUAL;
    private static CategoryProductSource $RULE;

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

    public static function MANUAL(): CategoryProductSource
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new CategoryProductSource('manual');
        }
        return self::$MANUAL;
    }
    public static function RULE(): CategoryProductSource
    {
        if (!isset(self::$RULE)) {
            self::$RULE = new CategoryProductSource('rule');
        }
        return self::$RULE;
    }
}
