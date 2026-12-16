<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PromotionEndedRecurrenceKind implements JsonSerializable
{
    private static PromotionEndedRecurrenceKind $NONE;
    private static PromotionEndedRecurrenceKind $WEEKDAYS;
    private static PromotionEndedRecurrenceKind $DAYSOFMONTH;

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

    public static function NONE(): PromotionEndedRecurrenceKind
    {
        if (!isset(self::$NONE)) {
            self::$NONE = new PromotionEndedRecurrenceKind('none');
        }
        return self::$NONE;
    }
    public static function WEEKDAYS(): PromotionEndedRecurrenceKind
    {
        if (!isset(self::$WEEKDAYS)) {
            self::$WEEKDAYS = new PromotionEndedRecurrenceKind('weekdays');
        }
        return self::$WEEKDAYS;
    }
    public static function DAYSOFMONTH(): PromotionEndedRecurrenceKind
    {
        if (!isset(self::$DAYSOFMONTH)) {
            self::$DAYSOFMONTH = new PromotionEndedRecurrenceKind('days_of_month');
        }
        return self::$DAYSOFMONTH;
    }
}
