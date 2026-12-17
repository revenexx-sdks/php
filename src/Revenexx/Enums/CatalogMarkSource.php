<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CatalogMarkSource implements JsonSerializable
{
    private static CatalogMarkSource $AUTO;
    private static CatalogMarkSource $MANUAL;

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

    public static function AUTO(): CatalogMarkSource
    {
        if (!isset(self::$AUTO)) {
            self::$AUTO = new CatalogMarkSource('auto');
        }
        return self::$AUTO;
    }
    public static function MANUAL(): CatalogMarkSource
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new CatalogMarkSource('manual');
        }
        return self::$MANUAL;
    }
}
