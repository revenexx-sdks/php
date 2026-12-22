<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AvatarsGetScreenshotOutput implements JsonSerializable
{
    private static AvatarsGetScreenshotOutput $JPG;
    private static AvatarsGetScreenshotOutput $JPEG;
    private static AvatarsGetScreenshotOutput $PNG;
    private static AvatarsGetScreenshotOutput $WEBP;
    private static AvatarsGetScreenshotOutput $HEIC;
    private static AvatarsGetScreenshotOutput $AVIF;
    private static AvatarsGetScreenshotOutput $GIF;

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

    public static function JPG(): AvatarsGetScreenshotOutput
    {
        if (!isset(self::$JPG)) {
            self::$JPG = new AvatarsGetScreenshotOutput('jpg');
        }
        return self::$JPG;
    }
    public static function JPEG(): AvatarsGetScreenshotOutput
    {
        if (!isset(self::$JPEG)) {
            self::$JPEG = new AvatarsGetScreenshotOutput('jpeg');
        }
        return self::$JPEG;
    }
    public static function PNG(): AvatarsGetScreenshotOutput
    {
        if (!isset(self::$PNG)) {
            self::$PNG = new AvatarsGetScreenshotOutput('png');
        }
        return self::$PNG;
    }
    public static function WEBP(): AvatarsGetScreenshotOutput
    {
        if (!isset(self::$WEBP)) {
            self::$WEBP = new AvatarsGetScreenshotOutput('webp');
        }
        return self::$WEBP;
    }
    public static function HEIC(): AvatarsGetScreenshotOutput
    {
        if (!isset(self::$HEIC)) {
            self::$HEIC = new AvatarsGetScreenshotOutput('heic');
        }
        return self::$HEIC;
    }
    public static function AVIF(): AvatarsGetScreenshotOutput
    {
        if (!isset(self::$AVIF)) {
            self::$AVIF = new AvatarsGetScreenshotOutput('avif');
        }
        return self::$AVIF;
    }
    public static function GIF(): AvatarsGetScreenshotOutput
    {
        if (!isset(self::$GIF)) {
            self::$GIF = new AvatarsGetScreenshotOutput('gif');
        }
        return self::$GIF;
    }
}
