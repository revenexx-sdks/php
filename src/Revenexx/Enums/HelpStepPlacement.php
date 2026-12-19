<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpStepPlacement implements JsonSerializable
{
    private static HelpStepPlacement $AUTO;
    private static HelpStepPlacement $TOP;
    private static HelpStepPlacement $BOTTOM;
    private static HelpStepPlacement $LEFT;
    private static HelpStepPlacement $RIGHT;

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

    public static function AUTO(): HelpStepPlacement
    {
        if (!isset(self::$AUTO)) {
            self::$AUTO = new HelpStepPlacement('auto');
        }
        return self::$AUTO;
    }
    public static function TOP(): HelpStepPlacement
    {
        if (!isset(self::$TOP)) {
            self::$TOP = new HelpStepPlacement('top');
        }
        return self::$TOP;
    }
    public static function BOTTOM(): HelpStepPlacement
    {
        if (!isset(self::$BOTTOM)) {
            self::$BOTTOM = new HelpStepPlacement('bottom');
        }
        return self::$BOTTOM;
    }
    public static function LEFT(): HelpStepPlacement
    {
        if (!isset(self::$LEFT)) {
            self::$LEFT = new HelpStepPlacement('left');
        }
        return self::$LEFT;
    }
    public static function RIGHT(): HelpStepPlacement
    {
        if (!isset(self::$RIGHT)) {
            self::$RIGHT = new HelpStepPlacement('right');
        }
        return self::$RIGHT;
    }
}
