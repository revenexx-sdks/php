<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AppsRange implements JsonSerializable
{
    private static AppsRange $_24H;
    private static AppsRange $_30D;
    private static AppsRange $_90D;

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

    public static function _24H(): AppsRange
    {
        if (!isset(self::$_24H)) {
            self::$_24H = new AppsRange('24h');
        }
        return self::$_24H;
    }
    public static function _30D(): AppsRange
    {
        if (!isset(self::$_30D)) {
            self::$_30D = new AppsRange('30d');
        }
        return self::$_30D;
    }
    public static function _90D(): AppsRange
    {
        if (!isset(self::$_90D)) {
            self::$_90D = new AppsRange('90d');
        }
        return self::$_90D;
    }
}
