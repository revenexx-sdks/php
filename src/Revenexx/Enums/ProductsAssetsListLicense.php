<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ProductsAssetsListLicense implements JsonSerializable
{
    private static ProductsAssetsListLicense $OWN;
    private static ProductsAssetsListLicense $LICENSED;
    private static ProductsAssetsListLicense $ROYALTYFREE;
    private static ProductsAssetsListLicense $RIGHTSMANAGED;
    private static ProductsAssetsListLicense $MANUFACTURER;
    private static ProductsAssetsListLicense $EDITORIAL;
    private static ProductsAssetsListLicense $CCBY;
    private static ProductsAssetsListLicense $CCBYSA;
    private static ProductsAssetsListLicense $CC0;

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

    public static function OWN(): ProductsAssetsListLicense
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new ProductsAssetsListLicense('own');
        }
        return self::$OWN;
    }
    public static function LICENSED(): ProductsAssetsListLicense
    {
        if (!isset(self::$LICENSED)) {
            self::$LICENSED = new ProductsAssetsListLicense('licensed');
        }
        return self::$LICENSED;
    }
    public static function ROYALTYFREE(): ProductsAssetsListLicense
    {
        if (!isset(self::$ROYALTYFREE)) {
            self::$ROYALTYFREE = new ProductsAssetsListLicense('royalty_free');
        }
        return self::$ROYALTYFREE;
    }
    public static function RIGHTSMANAGED(): ProductsAssetsListLicense
    {
        if (!isset(self::$RIGHTSMANAGED)) {
            self::$RIGHTSMANAGED = new ProductsAssetsListLicense('rights_managed');
        }
        return self::$RIGHTSMANAGED;
    }
    public static function MANUFACTURER(): ProductsAssetsListLicense
    {
        if (!isset(self::$MANUFACTURER)) {
            self::$MANUFACTURER = new ProductsAssetsListLicense('manufacturer');
        }
        return self::$MANUFACTURER;
    }
    public static function EDITORIAL(): ProductsAssetsListLicense
    {
        if (!isset(self::$EDITORIAL)) {
            self::$EDITORIAL = new ProductsAssetsListLicense('editorial');
        }
        return self::$EDITORIAL;
    }
    public static function CCBY(): ProductsAssetsListLicense
    {
        if (!isset(self::$CCBY)) {
            self::$CCBY = new ProductsAssetsListLicense('cc_by');
        }
        return self::$CCBY;
    }
    public static function CCBYSA(): ProductsAssetsListLicense
    {
        if (!isset(self::$CCBYSA)) {
            self::$CCBYSA = new ProductsAssetsListLicense('cc_by_sa');
        }
        return self::$CCBYSA;
    }
    public static function CC0(): ProductsAssetsListLicense
    {
        if (!isset(self::$CC0)) {
            self::$CC0 = new ProductsAssetsListLicense('cc0');
        }
        return self::$CC0;
    }
}
