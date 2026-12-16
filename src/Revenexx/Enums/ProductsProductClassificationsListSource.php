<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ProductsProductClassificationsListSource implements JsonSerializable
{
    private static ProductsProductClassificationsListSource $IMPORT;
    private static ProductsProductClassificationsListSource $MANUAL;
    private static ProductsProductClassificationsListSource $DERIVED;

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

    public static function IMPORT(): ProductsProductClassificationsListSource
    {
        if (!isset(self::$IMPORT)) {
            self::$IMPORT = new ProductsProductClassificationsListSource('import');
        }
        return self::$IMPORT;
    }
    public static function MANUAL(): ProductsProductClassificationsListSource
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new ProductsProductClassificationsListSource('manual');
        }
        return self::$MANUAL;
    }
    public static function DERIVED(): ProductsProductClassificationsListSource
    {
        if (!isset(self::$DERIVED)) {
            self::$DERIVED = new ProductsProductClassificationsListSource('derived');
        }
        return self::$DERIVED;
    }
}
