<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsReleasesCompareKind implements JsonSerializable
{
    private static ClassificationsReleasesCompareKind $CLASSES;
    private static ClassificationsReleasesCompareKind $FEATURES;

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

    public static function CLASSES(): ClassificationsReleasesCompareKind
    {
        if (!isset(self::$CLASSES)) {
            self::$CLASSES = new ClassificationsReleasesCompareKind('classes');
        }
        return self::$CLASSES;
    }
    public static function FEATURES(): ClassificationsReleasesCompareKind
    {
        if (!isset(self::$FEATURES)) {
            self::$FEATURES = new ClassificationsReleasesCompareKind('features');
        }
        return self::$FEATURES;
    }
}
