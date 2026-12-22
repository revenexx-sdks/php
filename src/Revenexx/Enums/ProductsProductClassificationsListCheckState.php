<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ProductsProductClassificationsListCheckState implements JsonSerializable
{
    private static ProductsProductClassificationsListCheckState $VERIFIED;
    private static ProductsProductClassificationsListCheckState $UNVERIFIED;
    private static ProductsProductClassificationsListCheckState $MISSING;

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

    public static function VERIFIED(): ProductsProductClassificationsListCheckState
    {
        if (!isset(self::$VERIFIED)) {
            self::$VERIFIED = new ProductsProductClassificationsListCheckState('verified');
        }
        return self::$VERIFIED;
    }
    public static function UNVERIFIED(): ProductsProductClassificationsListCheckState
    {
        if (!isset(self::$UNVERIFIED)) {
            self::$UNVERIFIED = new ProductsProductClassificationsListCheckState('unverified');
        }
        return self::$UNVERIFIED;
    }
    public static function MISSING(): ProductsProductClassificationsListCheckState
    {
        if (!isset(self::$MISSING)) {
            self::$MISSING = new ProductsProductClassificationsListCheckState('missing');
        }
        return self::$MISSING;
    }
}
