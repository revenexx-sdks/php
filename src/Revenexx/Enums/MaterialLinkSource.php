<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MaterialLinkSource implements JsonSerializable
{
    private static MaterialLinkSource $STORAGE;
    private static MaterialLinkSource $EXTERNAL;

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

    public static function STORAGE(): MaterialLinkSource
    {
        if (!isset(self::$STORAGE)) {
            self::$STORAGE = new MaterialLinkSource('storage');
        }
        return self::$STORAGE;
    }
    public static function EXTERNAL(): MaterialLinkSource
    {
        if (!isset(self::$EXTERNAL)) {
            self::$EXTERNAL = new MaterialLinkSource('external');
        }
        return self::$EXTERNAL;
    }
}
