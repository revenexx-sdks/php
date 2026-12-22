<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SitesCreateVcsTriggerMode implements JsonSerializable
{
    private static SitesCreateVcsTriggerMode $PUSH;
    private static SitesCreateVcsTriggerMode $TAG;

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

    public static function PUSH(): SitesCreateVcsTriggerMode
    {
        if (!isset(self::$PUSH)) {
            self::$PUSH = new SitesCreateVcsTriggerMode('push');
        }
        return self::$PUSH;
    }
    public static function TAG(): SitesCreateVcsTriggerMode
    {
        if (!isset(self::$TAG)) {
            self::$TAG = new SitesCreateVcsTriggerMode('tag');
        }
        return self::$TAG;
    }
}
