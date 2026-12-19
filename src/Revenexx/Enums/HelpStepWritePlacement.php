<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpStepWritePlacement implements JsonSerializable
{
    private static HelpStepWritePlacement $AUTO;
    private static HelpStepWritePlacement $TOP;
    private static HelpStepWritePlacement $BOTTOM;
    private static HelpStepWritePlacement $LEFT;
    private static HelpStepWritePlacement $RIGHT;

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

    public static function AUTO(): HelpStepWritePlacement
    {
        if (!isset(self::$AUTO)) {
            self::$AUTO = new HelpStepWritePlacement('auto');
        }
        return self::$AUTO;
    }
    public static function TOP(): HelpStepWritePlacement
    {
        if (!isset(self::$TOP)) {
            self::$TOP = new HelpStepWritePlacement('top');
        }
        return self::$TOP;
    }
    public static function BOTTOM(): HelpStepWritePlacement
    {
        if (!isset(self::$BOTTOM)) {
            self::$BOTTOM = new HelpStepWritePlacement('bottom');
        }
        return self::$BOTTOM;
    }
    public static function LEFT(): HelpStepWritePlacement
    {
        if (!isset(self::$LEFT)) {
            self::$LEFT = new HelpStepWritePlacement('left');
        }
        return self::$LEFT;
    }
    public static function RIGHT(): HelpStepWritePlacement
    {
        if (!isset(self::$RIGHT)) {
            self::$RIGHT = new HelpStepWritePlacement('right');
        }
        return self::$RIGHT;
    }
}
