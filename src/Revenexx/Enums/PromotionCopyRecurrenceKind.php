<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PromotionCopyRecurrenceKind implements JsonSerializable
{
    private static PromotionCopyRecurrenceKind $NONE;
    private static PromotionCopyRecurrenceKind $WEEKDAYS;
    private static PromotionCopyRecurrenceKind $DAYSOFMONTH;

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

    public static function NONE(): PromotionCopyRecurrenceKind
    {
        if (!isset(self::$NONE)) {
            self::$NONE = new PromotionCopyRecurrenceKind('none');
        }
        return self::$NONE;
    }
    public static function WEEKDAYS(): PromotionCopyRecurrenceKind
    {
        if (!isset(self::$WEEKDAYS)) {
            self::$WEEKDAYS = new PromotionCopyRecurrenceKind('weekdays');
        }
        return self::$WEEKDAYS;
    }
    public static function DAYSOFMONTH(): PromotionCopyRecurrenceKind
    {
        if (!isset(self::$DAYSOFMONTH)) {
            self::$DAYSOFMONTH = new PromotionCopyRecurrenceKind('days_of_month');
        }
        return self::$DAYSOFMONTH;
    }
}
