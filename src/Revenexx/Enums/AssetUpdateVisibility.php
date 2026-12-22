<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AssetUpdateVisibility implements JsonSerializable
{
    private static AssetUpdateVisibility $PUBLIC;
    private static AssetUpdateVisibility $PRIVATE;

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

    public static function PUBLIC(): AssetUpdateVisibility
    {
        if (!isset(self::$PUBLIC)) {
            self::$PUBLIC = new AssetUpdateVisibility('public');
        }
        return self::$PUBLIC;
    }
    public static function PRIVATE(): AssetUpdateVisibility
    {
        if (!isset(self::$PRIVATE)) {
            self::$PRIVATE = new AssetUpdateVisibility('private');
        }
        return self::$PRIVATE;
    }
}
