<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CompanyAssetContentType implements JsonSerializable
{
    private static CompanyAssetContentType $IMAGESVGXML;
    private static CompanyAssetContentType $IMAGEPNG;
    private static CompanyAssetContentType $IMAGEWEBP;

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

    public static function IMAGESVGXML(): CompanyAssetContentType
    {
        if (!isset(self::$IMAGESVGXML)) {
            self::$IMAGESVGXML = new CompanyAssetContentType('image/svg+xml');
        }
        return self::$IMAGESVGXML;
    }
    public static function IMAGEPNG(): CompanyAssetContentType
    {
        if (!isset(self::$IMAGEPNG)) {
            self::$IMAGEPNG = new CompanyAssetContentType('image/png');
        }
        return self::$IMAGEPNG;
    }
    public static function IMAGEWEBP(): CompanyAssetContentType
    {
        if (!isset(self::$IMAGEWEBP)) {
            self::$IMAGEWEBP = new CompanyAssetContentType('image/webp');
        }
        return self::$IMAGEWEBP;
    }
}
