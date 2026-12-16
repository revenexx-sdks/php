<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CategoryProductKind implements JsonSerializable
{
    private static CategoryProductKind $SIMPLE;
    private static CategoryProductKind $MODEL;
    private static CategoryProductKind $VARIANT;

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

    public static function SIMPLE(): CategoryProductKind
    {
        if (!isset(self::$SIMPLE)) {
            self::$SIMPLE = new CategoryProductKind('simple');
        }
        return self::$SIMPLE;
    }
    public static function MODEL(): CategoryProductKind
    {
        if (!isset(self::$MODEL)) {
            self::$MODEL = new CategoryProductKind('model');
        }
        return self::$MODEL;
    }
    public static function VARIANT(): CategoryProductKind
    {
        if (!isset(self::$VARIANT)) {
            self::$VARIANT = new CategoryProductKind('variant');
        }
        return self::$VARIANT;
    }
}
