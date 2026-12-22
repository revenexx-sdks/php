<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AppsCreateVcsTriggerMode implements JsonSerializable
{
    private static AppsCreateVcsTriggerMode $PUSH;
    private static AppsCreateVcsTriggerMode $TAG;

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

    public static function PUSH(): AppsCreateVcsTriggerMode
    {
        if (!isset(self::$PUSH)) {
            self::$PUSH = new AppsCreateVcsTriggerMode('push');
        }
        return self::$PUSH;
    }
    public static function TAG(): AppsCreateVcsTriggerMode
    {
        if (!isset(self::$TAG)) {
            self::$TAG = new AppsCreateVcsTriggerMode('tag');
        }
        return self::$TAG;
    }
}
