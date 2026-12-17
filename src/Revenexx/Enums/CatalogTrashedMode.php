<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CatalogTrashedMode implements JsonSerializable
{
    private static CatalogTrashedMode $EXCLUDE;
    private static CatalogTrashedMode $ONLY;
    private static CatalogTrashedMode $INCLUDE;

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

    public static function EXCLUDE(): CatalogTrashedMode
    {
        if (!isset(self::$EXCLUDE)) {
            self::$EXCLUDE = new CatalogTrashedMode('exclude');
        }
        return self::$EXCLUDE;
    }
    public static function ONLY(): CatalogTrashedMode
    {
        if (!isset(self::$ONLY)) {
            self::$ONLY = new CatalogTrashedMode('only');
        }
        return self::$ONLY;
    }
    public static function INCLUDE(): CatalogTrashedMode
    {
        if (!isset(self::$INCLUDE)) {
            self::$INCLUDE = new CatalogTrashedMode('include');
        }
        return self::$INCLUDE;
    }
}
