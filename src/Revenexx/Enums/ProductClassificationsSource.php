<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ProductClassificationsSource implements JsonSerializable
{
    private static ProductClassificationsSource $IMPORT;
    private static ProductClassificationsSource $MANUAL;
    private static ProductClassificationsSource $DERIVED;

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

    public static function IMPORT(): ProductClassificationsSource
    {
        if (!isset(self::$IMPORT)) {
            self::$IMPORT = new ProductClassificationsSource('import');
        }
        return self::$IMPORT;
    }
    public static function MANUAL(): ProductClassificationsSource
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new ProductClassificationsSource('manual');
        }
        return self::$MANUAL;
    }
    public static function DERIVED(): ProductClassificationsSource
    {
        if (!isset(self::$DERIVED)) {
            self::$DERIVED = new ProductClassificationsSource('derived');
        }
        return self::$DERIVED;
    }
}
