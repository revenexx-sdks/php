<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AppsUpdateVcsTriggerMode implements JsonSerializable
{
    private static AppsUpdateVcsTriggerMode $PUSH;
    private static AppsUpdateVcsTriggerMode $TAG;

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

    public static function PUSH(): AppsUpdateVcsTriggerMode
    {
        if (!isset(self::$PUSH)) {
            self::$PUSH = new AppsUpdateVcsTriggerMode('push');
        }
        return self::$PUSH;
    }
    public static function TAG(): AppsUpdateVcsTriggerMode
    {
        if (!isset(self::$TAG)) {
            self::$TAG = new AppsUpdateVcsTriggerMode('tag');
        }
        return self::$TAG;
    }
}
