<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpStepAdvance implements JsonSerializable
{
    private static HelpStepAdvance $NEXT;
    private static HelpStepAdvance $CLICK;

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

    public static function NEXT(): HelpStepAdvance
    {
        if (!isset(self::$NEXT)) {
            self::$NEXT = new HelpStepAdvance('next');
        }
        return self::$NEXT;
    }
    public static function CLICK(): HelpStepAdvance
    {
        if (!isset(self::$CLICK)) {
            self::$CLICK = new HelpStepAdvance('click');
        }
        return self::$CLICK;
    }
}
