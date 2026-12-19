<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpStepWriteAdvance implements JsonSerializable
{
    private static HelpStepWriteAdvance $NEXT;
    private static HelpStepWriteAdvance $CLICK;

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

    public static function NEXT(): HelpStepWriteAdvance
    {
        if (!isset(self::$NEXT)) {
            self::$NEXT = new HelpStepWriteAdvance('next');
        }
        return self::$NEXT;
    }
    public static function CLICK(): HelpStepWriteAdvance
    {
        if (!isset(self::$CLICK)) {
            self::$CLICK = new HelpStepWriteAdvance('click');
        }
        return self::$CLICK;
    }
}
