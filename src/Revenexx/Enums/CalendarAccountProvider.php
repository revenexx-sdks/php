<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CalendarAccountProvider implements JsonSerializable
{
    private static CalendarAccountProvider $MICROSOFT;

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

    public static function MICROSOFT(): CalendarAccountProvider
    {
        if (!isset(self::$MICROSOFT)) {
            self::$MICROSOFT = new CalendarAccountProvider('microsoft');
        }
        return self::$MICROSOFT;
    }
}
