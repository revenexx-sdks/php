<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ProductsProductBadgesListSource implements JsonSerializable
{
    private static ProductsProductBadgesListSource $RULE;
    private static ProductsProductBadgesListSource $ASSIGNMENT;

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

    public static function RULE(): ProductsProductBadgesListSource
    {
        if (!isset(self::$RULE)) {
            self::$RULE = new ProductsProductBadgesListSource('rule');
        }
        return self::$RULE;
    }
    public static function ASSIGNMENT(): ProductsProductBadgesListSource
    {
        if (!isset(self::$ASSIGNMENT)) {
            self::$ASSIGNMENT = new ProductsProductBadgesListSource('assignment');
        }
        return self::$ASSIGNMENT;
    }
}
