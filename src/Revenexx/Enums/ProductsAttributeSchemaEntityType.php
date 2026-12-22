<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ProductsAttributeSchemaEntityType implements JsonSerializable
{
    private static ProductsAttributeSchemaEntityType $PRODUCT;
    private static ProductsAttributeSchemaEntityType $REFERENCEENTITY;
    private static ProductsAttributeSchemaEntityType $ASSET;
    private static ProductsAttributeSchemaEntityType $CATEGORY;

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

    public static function PRODUCT(): ProductsAttributeSchemaEntityType
    {
        if (!isset(self::$PRODUCT)) {
            self::$PRODUCT = new ProductsAttributeSchemaEntityType('product');
        }
        return self::$PRODUCT;
    }
    public static function REFERENCEENTITY(): ProductsAttributeSchemaEntityType
    {
        if (!isset(self::$REFERENCEENTITY)) {
            self::$REFERENCEENTITY = new ProductsAttributeSchemaEntityType('reference_entity');
        }
        return self::$REFERENCEENTITY;
    }
    public static function ASSET(): ProductsAttributeSchemaEntityType
    {
        if (!isset(self::$ASSET)) {
            self::$ASSET = new ProductsAttributeSchemaEntityType('asset');
        }
        return self::$ASSET;
    }
    public static function CATEGORY(): ProductsAttributeSchemaEntityType
    {
        if (!isset(self::$CATEGORY)) {
            self::$CATEGORY = new ProductsAttributeSchemaEntityType('category');
        }
        return self::$CATEGORY;
    }
}
