<?php

namespace Revenexx\Enums;

use JsonSerializable;

class BonusProgressState implements JsonSerializable
{
    private static BonusProgressState $ACTIVE;
    private static BonusProgressState $CALCULATED;
    private static BonusProgressState $APPROVED;
    private static BonusProgressState $PAID;
    private static BonusProgressState $FORFEITED;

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

    public static function ACTIVE(): BonusProgressState
    {
        if (!isset(self::$ACTIVE)) {
            self::$ACTIVE = new BonusProgressState('active');
        }
        return self::$ACTIVE;
    }
    public static function CALCULATED(): BonusProgressState
    {
        if (!isset(self::$CALCULATED)) {
            self::$CALCULATED = new BonusProgressState('calculated');
        }
        return self::$CALCULATED;
    }
    public static function APPROVED(): BonusProgressState
    {
        if (!isset(self::$APPROVED)) {
            self::$APPROVED = new BonusProgressState('approved');
        }
        return self::$APPROVED;
    }
    public static function PAID(): BonusProgressState
    {
        if (!isset(self::$PAID)) {
            self::$PAID = new BonusProgressState('paid');
        }
        return self::$PAID;
    }
    public static function FORFEITED(): BonusProgressState
    {
        if (!isset(self::$FORFEITED)) {
            self::$FORFEITED = new BonusProgressState('forfeited');
        }
        return self::$FORFEITED;
    }
}
