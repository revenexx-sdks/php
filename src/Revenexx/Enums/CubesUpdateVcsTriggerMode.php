<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CubesUpdateVcsTriggerMode implements JsonSerializable
{
    private static CubesUpdateVcsTriggerMode $PUSH;
    private static CubesUpdateVcsTriggerMode $TAG;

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

    public static function PUSH(): CubesUpdateVcsTriggerMode
    {
        if (!isset(self::$PUSH)) {
            self::$PUSH = new CubesUpdateVcsTriggerMode('push');
        }
        return self::$PUSH;
    }
    public static function TAG(): CubesUpdateVcsTriggerMode
    {
        if (!isset(self::$TAG)) {
            self::$TAG = new CubesUpdateVcsTriggerMode('tag');
        }
        return self::$TAG;
    }
}
