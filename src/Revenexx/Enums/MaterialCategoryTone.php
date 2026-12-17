<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MaterialCategoryTone implements JsonSerializable
{
    private static MaterialCategoryTone $NEUTRAL;
    private static MaterialCategoryTone $INFO;
    private static MaterialCategoryTone $SUCCESS;
    private static MaterialCategoryTone $WARNING;
    private static MaterialCategoryTone $DANGER;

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

    public static function NEUTRAL(): MaterialCategoryTone
    {
        if (!isset(self::$NEUTRAL)) {
            self::$NEUTRAL = new MaterialCategoryTone('neutral');
        }
        return self::$NEUTRAL;
    }
    public static function INFO(): MaterialCategoryTone
    {
        if (!isset(self::$INFO)) {
            self::$INFO = new MaterialCategoryTone('info');
        }
        return self::$INFO;
    }
    public static function SUCCESS(): MaterialCategoryTone
    {
        if (!isset(self::$SUCCESS)) {
            self::$SUCCESS = new MaterialCategoryTone('success');
        }
        return self::$SUCCESS;
    }
    public static function WARNING(): MaterialCategoryTone
    {
        if (!isset(self::$WARNING)) {
            self::$WARNING = new MaterialCategoryTone('warning');
        }
        return self::$WARNING;
    }
    public static function DANGER(): MaterialCategoryTone
    {
        if (!isset(self::$DANGER)) {
            self::$DANGER = new MaterialCategoryTone('danger');
        }
        return self::$DANGER;
    }
}
