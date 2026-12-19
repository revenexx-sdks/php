<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpStepChangeAdvance implements JsonSerializable
{
    private static HelpStepChangeAdvance $NEXT;
    private static HelpStepChangeAdvance $CLICK;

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

    public static function NEXT(): HelpStepChangeAdvance
    {
        if (!isset(self::$NEXT)) {
            self::$NEXT = new HelpStepChangeAdvance('next');
        }
        return self::$NEXT;
    }
    public static function CLICK(): HelpStepChangeAdvance
    {
        if (!isset(self::$CLICK)) {
            self::$CLICK = new HelpStepChangeAdvance('click');
        }
        return self::$CLICK;
    }
}
