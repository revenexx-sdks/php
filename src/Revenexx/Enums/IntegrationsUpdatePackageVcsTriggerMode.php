<?php

namespace Revenexx\Enums;

use JsonSerializable;

class IntegrationsUpdatePackageVcsTriggerMode implements JsonSerializable
{
    private static IntegrationsUpdatePackageVcsTriggerMode $PUSH;
    private static IntegrationsUpdatePackageVcsTriggerMode $TAG;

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

    public static function PUSH(): IntegrationsUpdatePackageVcsTriggerMode
    {
        if (!isset(self::$PUSH)) {
            self::$PUSH = new IntegrationsUpdatePackageVcsTriggerMode('push');
        }
        return self::$PUSH;
    }
    public static function TAG(): IntegrationsUpdatePackageVcsTriggerMode
    {
        if (!isset(self::$TAG)) {
            self::$TAG = new IntegrationsUpdatePackageVcsTriggerMode('tag');
        }
        return self::$TAG;
    }
}
