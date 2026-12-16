<?php

namespace Revenexx\Enums;

use JsonSerializable;

class BadgeTone implements JsonSerializable
{
    private static BadgeTone $SALE;
    private static BadgeTone $INFO;
    private static BadgeTone $SUCCESS;
    private static BadgeTone $WARNING;
    private static BadgeTone $NEUTRAL;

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

    public static function SALE(): BadgeTone
    {
        if (!isset(self::$SALE)) {
            self::$SALE = new BadgeTone('sale');
        }
        return self::$SALE;
    }
    public static function INFO(): BadgeTone
    {
        if (!isset(self::$INFO)) {
            self::$INFO = new BadgeTone('info');
        }
        return self::$INFO;
    }
    public static function SUCCESS(): BadgeTone
    {
        if (!isset(self::$SUCCESS)) {
            self::$SUCCESS = new BadgeTone('success');
        }
        return self::$SUCCESS;
    }
    public static function WARNING(): BadgeTone
    {
        if (!isset(self::$WARNING)) {
            self::$WARNING = new BadgeTone('warning');
        }
        return self::$WARNING;
    }
    public static function NEUTRAL(): BadgeTone
    {
        if (!isset(self::$NEUTRAL)) {
            self::$NEUTRAL = new BadgeTone('neutral');
        }
        return self::$NEUTRAL;
    }
}
