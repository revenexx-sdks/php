<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CubesCreateVcsTriggerMode implements JsonSerializable
{
    private static CubesCreateVcsTriggerMode $PUSH;
    private static CubesCreateVcsTriggerMode $TAG;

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

    public static function PUSH(): CubesCreateVcsTriggerMode
    {
        if (!isset(self::$PUSH)) {
            self::$PUSH = new CubesCreateVcsTriggerMode('push');
        }
        return self::$PUSH;
    }
    public static function TAG(): CubesCreateVcsTriggerMode
    {
        if (!isset(self::$TAG)) {
            self::$TAG = new CubesCreateVcsTriggerMode('tag');
        }
        return self::$TAG;
    }
}
