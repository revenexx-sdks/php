<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MaterialSource implements JsonSerializable
{
    private static MaterialSource $STORAGE;
    private static MaterialSource $EXTERNAL;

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

    public static function STORAGE(): MaterialSource
    {
        if (!isset(self::$STORAGE)) {
            self::$STORAGE = new MaterialSource('storage');
        }
        return self::$STORAGE;
    }
    public static function EXTERNAL(): MaterialSource
    {
        if (!isset(self::$EXTERNAL)) {
            self::$EXTERNAL = new MaterialSource('external');
        }
        return self::$EXTERNAL;
    }
}
