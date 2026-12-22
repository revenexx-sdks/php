<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsReleasesCompareChange implements JsonSerializable
{
    private static ClassificationsReleasesCompareChange $NEW;
    private static ClassificationsReleasesCompareChange $CHANGED;
    private static ClassificationsReleasesCompareChange $DROPPED;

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

    public static function NEW(): ClassificationsReleasesCompareChange
    {
        if (!isset(self::$NEW)) {
            self::$NEW = new ClassificationsReleasesCompareChange('new');
        }
        return self::$NEW;
    }
    public static function CHANGED(): ClassificationsReleasesCompareChange
    {
        if (!isset(self::$CHANGED)) {
            self::$CHANGED = new ClassificationsReleasesCompareChange('changed');
        }
        return self::$CHANGED;
    }
    public static function DROPPED(): ClassificationsReleasesCompareChange
    {
        if (!isset(self::$DROPPED)) {
            self::$DROPPED = new ClassificationsReleasesCompareChange('dropped');
        }
        return self::$DROPPED;
    }
}
