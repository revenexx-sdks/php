<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ProductsTrashed implements JsonSerializable
{
    private static ProductsTrashed $ONLY;
    private static ProductsTrashed $INCLUDE;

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

    public static function ONLY(): ProductsTrashed
    {
        if (!isset(self::$ONLY)) {
            self::$ONLY = new ProductsTrashed('only');
        }
        return self::$ONLY;
    }
    public static function INCLUDE(): ProductsTrashed
    {
        if (!isset(self::$INCLUDE)) {
            self::$INCLUDE = new ProductsTrashed('include');
        }
        return self::$INCLUDE;
    }
}
