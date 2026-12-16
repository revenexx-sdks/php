<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LegalFormUpdateRequestTone implements JsonSerializable
{
    private static LegalFormUpdateRequestTone $NEUTRAL;
    private static LegalFormUpdateRequestTone $INFO;
    private static LegalFormUpdateRequestTone $SUCCESS;
    private static LegalFormUpdateRequestTone $WARNING;
    private static LegalFormUpdateRequestTone $DANGER;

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

    public static function NEUTRAL(): LegalFormUpdateRequestTone
    {
        if (!isset(self::$NEUTRAL)) {
            self::$NEUTRAL = new LegalFormUpdateRequestTone('neutral');
        }
        return self::$NEUTRAL;
    }
    public static function INFO(): LegalFormUpdateRequestTone
    {
        if (!isset(self::$INFO)) {
            self::$INFO = new LegalFormUpdateRequestTone('info');
        }
        return self::$INFO;
    }
    public static function SUCCESS(): LegalFormUpdateRequestTone
    {
        if (!isset(self::$SUCCESS)) {
            self::$SUCCESS = new LegalFormUpdateRequestTone('success');
        }
        return self::$SUCCESS;
    }
    public static function WARNING(): LegalFormUpdateRequestTone
    {
        if (!isset(self::$WARNING)) {
            self::$WARNING = new LegalFormUpdateRequestTone('warning');
        }
        return self::$WARNING;
    }
    public static function DANGER(): LegalFormUpdateRequestTone
    {
        if (!isset(self::$DANGER)) {
            self::$DANGER = new LegalFormUpdateRequestTone('danger');
        }
        return self::$DANGER;
    }
}
