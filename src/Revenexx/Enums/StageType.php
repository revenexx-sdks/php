<?php

namespace Revenexx\Enums;

use JsonSerializable;

class StageType implements JsonSerializable
{
    private static StageType $OPEN;
    private static StageType $WON;
    private static StageType $LOST;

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

    public static function OPEN(): StageType
    {
        if (!isset(self::$OPEN)) {
            self::$OPEN = new StageType('open');
        }
        return self::$OPEN;
    }
    public static function WON(): StageType
    {
        if (!isset(self::$WON)) {
            self::$WON = new StageType('won');
        }
        return self::$WON;
    }
    public static function LOST(): StageType
    {
        if (!isset(self::$LOST)) {
            self::$LOST = new StageType('lost');
        }
        return self::$LOST;
    }
}
