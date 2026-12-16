<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ProductsBadgesListTone implements JsonSerializable
{
    private static ProductsBadgesListTone $SALE;
    private static ProductsBadgesListTone $INFO;
    private static ProductsBadgesListTone $SUCCESS;
    private static ProductsBadgesListTone $WARNING;
    private static ProductsBadgesListTone $NEUTRAL;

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

    public static function SALE(): ProductsBadgesListTone
    {
        if (!isset(self::$SALE)) {
            self::$SALE = new ProductsBadgesListTone('sale');
        }
        return self::$SALE;
    }
    public static function INFO(): ProductsBadgesListTone
    {
        if (!isset(self::$INFO)) {
            self::$INFO = new ProductsBadgesListTone('info');
        }
        return self::$INFO;
    }
    public static function SUCCESS(): ProductsBadgesListTone
    {
        if (!isset(self::$SUCCESS)) {
            self::$SUCCESS = new ProductsBadgesListTone('success');
        }
        return self::$SUCCESS;
    }
    public static function WARNING(): ProductsBadgesListTone
    {
        if (!isset(self::$WARNING)) {
            self::$WARNING = new ProductsBadgesListTone('warning');
        }
        return self::$WARNING;
    }
    public static function NEUTRAL(): ProductsBadgesListTone
    {
        if (!isset(self::$NEUTRAL)) {
            self::$NEUTRAL = new ProductsBadgesListTone('neutral');
        }
        return self::$NEUTRAL;
    }
}
