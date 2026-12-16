<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CompanyAssetWarnings implements JsonSerializable
{
    private static CompanyAssetWarnings $NOTRANSPARENCY;
    private static CompanyAssetWarnings $LOWCONTRAST;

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

    public static function NOTRANSPARENCY(): CompanyAssetWarnings
    {
        if (!isset(self::$NOTRANSPARENCY)) {
            self::$NOTRANSPARENCY = new CompanyAssetWarnings('no_transparency');
        }
        return self::$NOTRANSPARENCY;
    }
    public static function LOWCONTRAST(): CompanyAssetWarnings
    {
        if (!isset(self::$LOWCONTRAST)) {
            self::$LOWCONTRAST = new CompanyAssetWarnings('low_contrast');
        }
        return self::$LOWCONTRAST;
    }
}
