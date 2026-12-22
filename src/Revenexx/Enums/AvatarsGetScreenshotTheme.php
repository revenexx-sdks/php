<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AvatarsGetScreenshotTheme implements JsonSerializable
{
    private static AvatarsGetScreenshotTheme $LIGHT;
    private static AvatarsGetScreenshotTheme $DARK;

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

    public static function LIGHT(): AvatarsGetScreenshotTheme
    {
        if (!isset(self::$LIGHT)) {
            self::$LIGHT = new AvatarsGetScreenshotTheme('light');
        }
        return self::$LIGHT;
    }
    public static function DARK(): AvatarsGetScreenshotTheme
    {
        if (!isset(self::$DARK)) {
            self::$DARK = new AvatarsGetScreenshotTheme('dark');
        }
        return self::$DARK;
    }
}
