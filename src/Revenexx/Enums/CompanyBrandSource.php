<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CompanyBrandSource implements JsonSerializable
{
    private static CompanyBrandSource $REQUEST;
    private static CompanyBrandSource $SELLER;
    private static CompanyBrandSource $DEFAULT;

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

    public static function REQUEST(): CompanyBrandSource
    {
        if (!isset(self::$REQUEST)) {
            self::$REQUEST = new CompanyBrandSource('request');
        }
        return self::$REQUEST;
    }
    public static function SELLER(): CompanyBrandSource
    {
        if (!isset(self::$SELLER)) {
            self::$SELLER = new CompanyBrandSource('seller');
        }
        return self::$SELLER;
    }
    public static function DEFAULT(): CompanyBrandSource
    {
        if (!isset(self::$DEFAULT)) {
            self::$DEFAULT = new CompanyBrandSource('default');
        }
        return self::$DEFAULT;
    }
}
