<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CatalogVersionRecognition implements JsonSerializable
{
    private static CatalogVersionRecognition $NONE;
    private static CatalogVersionRecognition $RUNNING;
    private static CatalogVersionRecognition $DONE;
    private static CatalogVersionRecognition $FAILED;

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

    public static function NONE(): CatalogVersionRecognition
    {
        if (!isset(self::$NONE)) {
            self::$NONE = new CatalogVersionRecognition('none');
        }
        return self::$NONE;
    }
    public static function RUNNING(): CatalogVersionRecognition
    {
        if (!isset(self::$RUNNING)) {
            self::$RUNNING = new CatalogVersionRecognition('running');
        }
        return self::$RUNNING;
    }
    public static function DONE(): CatalogVersionRecognition
    {
        if (!isset(self::$DONE)) {
            self::$DONE = new CatalogVersionRecognition('done');
        }
        return self::$DONE;
    }
    public static function FAILED(): CatalogVersionRecognition
    {
        if (!isset(self::$FAILED)) {
            self::$FAILED = new CatalogVersionRecognition('failed');
        }
        return self::$FAILED;
    }
}
