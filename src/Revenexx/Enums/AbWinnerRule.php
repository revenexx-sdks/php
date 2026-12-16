<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AbWinnerRule implements JsonSerializable
{
    private static AbWinnerRule $OPENRATE;
    private static AbWinnerRule $CLICKRATE;
    private static AbWinnerRule $REVENUE;
    private static AbWinnerRule $MANUAL;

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

    public static function OPENRATE(): AbWinnerRule
    {
        if (!isset(self::$OPENRATE)) {
            self::$OPENRATE = new AbWinnerRule('open_rate');
        }
        return self::$OPENRATE;
    }
    public static function CLICKRATE(): AbWinnerRule
    {
        if (!isset(self::$CLICKRATE)) {
            self::$CLICKRATE = new AbWinnerRule('click_rate');
        }
        return self::$CLICKRATE;
    }
    public static function REVENUE(): AbWinnerRule
    {
        if (!isset(self::$REVENUE)) {
            self::$REVENUE = new AbWinnerRule('revenue');
        }
        return self::$REVENUE;
    }
    public static function MANUAL(): AbWinnerRule
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new AbWinnerRule('manual');
        }
        return self::$MANUAL;
    }
}
