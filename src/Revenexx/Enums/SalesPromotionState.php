<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SalesPromotionState implements JsonSerializable
{
    private static SalesPromotionState $RUNNING;
    private static SalesPromotionState $SCHEDULED;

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

    public static function RUNNING(): SalesPromotionState
    {
        if (!isset(self::$RUNNING)) {
            self::$RUNNING = new SalesPromotionState('running');
        }
        return self::$RUNNING;
    }
    public static function SCHEDULED(): SalesPromotionState
    {
        if (!isset(self::$SCHEDULED)) {
            self::$SCHEDULED = new SalesPromotionState('scheduled');
        }
        return self::$SCHEDULED;
    }
}
