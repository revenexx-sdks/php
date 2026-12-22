<?php

namespace Revenexx\Enums;

use JsonSerializable;

class IntegrationsCreatePackageVcsTriggerMode implements JsonSerializable
{
    private static IntegrationsCreatePackageVcsTriggerMode $PUSH;
    private static IntegrationsCreatePackageVcsTriggerMode $TAG;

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

    public static function PUSH(): IntegrationsCreatePackageVcsTriggerMode
    {
        if (!isset(self::$PUSH)) {
            self::$PUSH = new IntegrationsCreatePackageVcsTriggerMode('push');
        }
        return self::$PUSH;
    }
    public static function TAG(): IntegrationsCreatePackageVcsTriggerMode
    {
        if (!isset(self::$TAG)) {
            self::$TAG = new IntegrationsCreatePackageVcsTriggerMode('tag');
        }
        return self::$TAG;
    }
}
