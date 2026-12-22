<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SitesUpdateVcsTriggerMode implements JsonSerializable
{
    private static SitesUpdateVcsTriggerMode $PUSH;
    private static SitesUpdateVcsTriggerMode $TAG;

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

    public static function PUSH(): SitesUpdateVcsTriggerMode
    {
        if (!isset(self::$PUSH)) {
            self::$PUSH = new SitesUpdateVcsTriggerMode('push');
        }
        return self::$PUSH;
    }
    public static function TAG(): SitesUpdateVcsTriggerMode
    {
        if (!isset(self::$TAG)) {
            self::$TAG = new SitesUpdateVcsTriggerMode('tag');
        }
        return self::$TAG;
    }
}
