<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CatalogVersionStatus implements JsonSerializable
{
    private static CatalogVersionStatus $PROCESSING;
    private static CatalogVersionStatus $REVIEW;
    private static CatalogVersionStatus $PUBLISHED;
    private static CatalogVersionStatus $FAILED;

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

    public static function PROCESSING(): CatalogVersionStatus
    {
        if (!isset(self::$PROCESSING)) {
            self::$PROCESSING = new CatalogVersionStatus('processing');
        }
        return self::$PROCESSING;
    }
    public static function REVIEW(): CatalogVersionStatus
    {
        if (!isset(self::$REVIEW)) {
            self::$REVIEW = new CatalogVersionStatus('review');
        }
        return self::$REVIEW;
    }
    public static function PUBLISHED(): CatalogVersionStatus
    {
        if (!isset(self::$PUBLISHED)) {
            self::$PUBLISHED = new CatalogVersionStatus('published');
        }
        return self::$PUBLISHED;
    }
    public static function FAILED(): CatalogVersionStatus
    {
        if (!isset(self::$FAILED)) {
            self::$FAILED = new CatalogVersionStatus('failed');
        }
        return self::$FAILED;
    }
}
