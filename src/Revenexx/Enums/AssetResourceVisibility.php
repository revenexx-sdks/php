<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AssetResourceVisibility implements JsonSerializable
{
    private static AssetResourceVisibility $PUBLIC;
    private static AssetResourceVisibility $PRIVATE;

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

    public static function PUBLIC(): AssetResourceVisibility
    {
        if (!isset(self::$PUBLIC)) {
            self::$PUBLIC = new AssetResourceVisibility('public');
        }
        return self::$PUBLIC;
    }
    public static function PRIVATE(): AssetResourceVisibility
    {
        if (!isset(self::$PRIVATE)) {
            self::$PRIVATE = new AssetResourceVisibility('private');
        }
        return self::$PRIVATE;
    }
}
