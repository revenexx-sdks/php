<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpStepChangePlacement implements JsonSerializable
{
    private static HelpStepChangePlacement $AUTO;
    private static HelpStepChangePlacement $TOP;
    private static HelpStepChangePlacement $BOTTOM;
    private static HelpStepChangePlacement $LEFT;
    private static HelpStepChangePlacement $RIGHT;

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

    public static function AUTO(): HelpStepChangePlacement
    {
        if (!isset(self::$AUTO)) {
            self::$AUTO = new HelpStepChangePlacement('auto');
        }
        return self::$AUTO;
    }
    public static function TOP(): HelpStepChangePlacement
    {
        if (!isset(self::$TOP)) {
            self::$TOP = new HelpStepChangePlacement('top');
        }
        return self::$TOP;
    }
    public static function BOTTOM(): HelpStepChangePlacement
    {
        if (!isset(self::$BOTTOM)) {
            self::$BOTTOM = new HelpStepChangePlacement('bottom');
        }
        return self::$BOTTOM;
    }
    public static function LEFT(): HelpStepChangePlacement
    {
        if (!isset(self::$LEFT)) {
            self::$LEFT = new HelpStepChangePlacement('left');
        }
        return self::$LEFT;
    }
    public static function RIGHT(): HelpStepChangePlacement
    {
        if (!isset(self::$RIGHT)) {
            self::$RIGHT = new HelpStepChangePlacement('right');
        }
        return self::$RIGHT;
    }
}
