<?php

namespace Revenexx\Enums;

use JsonSerializable;

class BadgesTone implements JsonSerializable
{
    private static BadgesTone $SALE;
    private static BadgesTone $INFO;
    private static BadgesTone $SUCCESS;
    private static BadgesTone $WARNING;
    private static BadgesTone $NEUTRAL;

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

    public static function SALE(): BadgesTone
    {
        if (!isset(self::$SALE)) {
            self::$SALE = new BadgesTone('sale');
        }
        return self::$SALE;
    }
    public static function INFO(): BadgesTone
    {
        if (!isset(self::$INFO)) {
            self::$INFO = new BadgesTone('info');
        }
        return self::$INFO;
    }
    public static function SUCCESS(): BadgesTone
    {
        if (!isset(self::$SUCCESS)) {
            self::$SUCCESS = new BadgesTone('success');
        }
        return self::$SUCCESS;
    }
    public static function WARNING(): BadgesTone
    {
        if (!isset(self::$WARNING)) {
            self::$WARNING = new BadgesTone('warning');
        }
        return self::$WARNING;
    }
    public static function NEUTRAL(): BadgesTone
    {
        if (!isset(self::$NEUTRAL)) {
            self::$NEUTRAL = new BadgesTone('neutral');
        }
        return self::$NEUTRAL;
    }
}
