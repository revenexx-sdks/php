<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AssetResourceKind implements JsonSerializable
{
    private static AssetResourceKind $IMAGE;
    private static AssetResourceKind $VIDEO;
    private static AssetResourceKind $AUDIO;
    private static AssetResourceKind $PDF;
    private static AssetResourceKind $DOCUMENT;
    private static AssetResourceKind $ARCHIVE;
    private static AssetResourceKind $MODEL3D;
    private static AssetResourceKind $OTHER;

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

    public static function IMAGE(): AssetResourceKind
    {
        if (!isset(self::$IMAGE)) {
            self::$IMAGE = new AssetResourceKind('image');
        }
        return self::$IMAGE;
    }
    public static function VIDEO(): AssetResourceKind
    {
        if (!isset(self::$VIDEO)) {
            self::$VIDEO = new AssetResourceKind('video');
        }
        return self::$VIDEO;
    }
    public static function AUDIO(): AssetResourceKind
    {
        if (!isset(self::$AUDIO)) {
            self::$AUDIO = new AssetResourceKind('audio');
        }
        return self::$AUDIO;
    }
    public static function PDF(): AssetResourceKind
    {
        if (!isset(self::$PDF)) {
            self::$PDF = new AssetResourceKind('pdf');
        }
        return self::$PDF;
    }
    public static function DOCUMENT(): AssetResourceKind
    {
        if (!isset(self::$DOCUMENT)) {
            self::$DOCUMENT = new AssetResourceKind('document');
        }
        return self::$DOCUMENT;
    }
    public static function ARCHIVE(): AssetResourceKind
    {
        if (!isset(self::$ARCHIVE)) {
            self::$ARCHIVE = new AssetResourceKind('archive');
        }
        return self::$ARCHIVE;
    }
    public static function MODEL3D(): AssetResourceKind
    {
        if (!isset(self::$MODEL3D)) {
            self::$MODEL3D = new AssetResourceKind('model3d');
        }
        return self::$MODEL3D;
    }
    public static function OTHER(): AssetResourceKind
    {
        if (!isset(self::$OTHER)) {
            self::$OTHER = new AssetResourceKind('other');
        }
        return self::$OTHER;
    }
}
