<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LegalFormCreateRequestTone implements JsonSerializable
{
    private static LegalFormCreateRequestTone $NEUTRAL;
    private static LegalFormCreateRequestTone $INFO;
    private static LegalFormCreateRequestTone $SUCCESS;
    private static LegalFormCreateRequestTone $WARNING;
    private static LegalFormCreateRequestTone $DANGER;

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

    public static function NEUTRAL(): LegalFormCreateRequestTone
    {
        if (!isset(self::$NEUTRAL)) {
            self::$NEUTRAL = new LegalFormCreateRequestTone('neutral');
        }
        return self::$NEUTRAL;
    }
    public static function INFO(): LegalFormCreateRequestTone
    {
        if (!isset(self::$INFO)) {
            self::$INFO = new LegalFormCreateRequestTone('info');
        }
        return self::$INFO;
    }
    public static function SUCCESS(): LegalFormCreateRequestTone
    {
        if (!isset(self::$SUCCESS)) {
            self::$SUCCESS = new LegalFormCreateRequestTone('success');
        }
        return self::$SUCCESS;
    }
    public static function WARNING(): LegalFormCreateRequestTone
    {
        if (!isset(self::$WARNING)) {
            self::$WARNING = new LegalFormCreateRequestTone('warning');
        }
        return self::$WARNING;
    }
    public static function DANGER(): LegalFormCreateRequestTone
    {
        if (!isset(self::$DANGER)) {
            self::$DANGER = new LegalFormCreateRequestTone('danger');
        }
        return self::$DANGER;
    }
}
