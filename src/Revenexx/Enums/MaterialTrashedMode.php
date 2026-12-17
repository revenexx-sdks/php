<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MaterialTrashedMode implements JsonSerializable
{
    private static MaterialTrashedMode $EXCLUDE;
    private static MaterialTrashedMode $ONLY;
    private static MaterialTrashedMode $INCLUDE;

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

    public static function EXCLUDE(): MaterialTrashedMode
    {
        if (!isset(self::$EXCLUDE)) {
            self::$EXCLUDE = new MaterialTrashedMode('exclude');
        }
        return self::$EXCLUDE;
    }
    public static function ONLY(): MaterialTrashedMode
    {
        if (!isset(self::$ONLY)) {
            self::$ONLY = new MaterialTrashedMode('only');
        }
        return self::$ONLY;
    }
    public static function INCLUDE(): MaterialTrashedMode
    {
        if (!isset(self::$INCLUDE)) {
            self::$INCLUDE = new MaterialTrashedMode('include');
        }
        return self::$INCLUDE;
    }
}
