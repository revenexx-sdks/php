<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ProductBadgeSource implements JsonSerializable
{
    private static ProductBadgeSource $RULE;
    private static ProductBadgeSource $ASSIGNMENT;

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

    public static function RULE(): ProductBadgeSource
    {
        if (!isset(self::$RULE)) {
            self::$RULE = new ProductBadgeSource('rule');
        }
        return self::$RULE;
    }
    public static function ASSIGNMENT(): ProductBadgeSource
    {
        if (!isset(self::$ASSIGNMENT)) {
            self::$ASSIGNMENT = new ProductBadgeSource('assignment');
        }
        return self::$ASSIGNMENT;
    }
}
