<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LegalFormTone implements JsonSerializable
{
    private static LegalFormTone $NEUTRAL;
    private static LegalFormTone $INFO;
    private static LegalFormTone $SUCCESS;
    private static LegalFormTone $WARNING;
    private static LegalFormTone $DANGER;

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

    public static function NEUTRAL(): LegalFormTone
    {
        if (!isset(self::$NEUTRAL)) {
            self::$NEUTRAL = new LegalFormTone('neutral');
        }
        return self::$NEUTRAL;
    }
    public static function INFO(): LegalFormTone
    {
        if (!isset(self::$INFO)) {
            self::$INFO = new LegalFormTone('info');
        }
        return self::$INFO;
    }
    public static function SUCCESS(): LegalFormTone
    {
        if (!isset(self::$SUCCESS)) {
            self::$SUCCESS = new LegalFormTone('success');
        }
        return self::$SUCCESS;
    }
    public static function WARNING(): LegalFormTone
    {
        if (!isset(self::$WARNING)) {
            self::$WARNING = new LegalFormTone('warning');
        }
        return self::$WARNING;
    }
    public static function DANGER(): LegalFormTone
    {
        if (!isset(self::$DANGER)) {
            self::$DANGER = new LegalFormTone('danger');
        }
        return self::$DANGER;
    }
}
