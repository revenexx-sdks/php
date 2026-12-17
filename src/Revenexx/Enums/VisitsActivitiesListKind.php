<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsActivitiesListKind implements JsonSerializable
{
    private static VisitsActivitiesListKind $NOTE;
    private static VisitsActivitiesListKind $CALL;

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

    public static function NOTE(): VisitsActivitiesListKind
    {
        if (!isset(self::$NOTE)) {
            self::$NOTE = new VisitsActivitiesListKind('note');
        }
        return self::$NOTE;
    }
    public static function CALL(): VisitsActivitiesListKind
    {
        if (!isset(self::$CALL)) {
            self::$CALL = new VisitsActivitiesListKind('call');
        }
        return self::$CALL;
    }
}
