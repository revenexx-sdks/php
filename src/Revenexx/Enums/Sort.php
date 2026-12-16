<?php

namespace Revenexx\Enums;

use JsonSerializable;

class Sort implements JsonSerializable
{
    private static Sort $CREATEDAT;
    private static Sort $STARTEDAT;
    private static Sort $DURATION;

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

    public static function CREATEDAT(): Sort
    {
        if (!isset(self::$CREATEDAT)) {
            self::$CREATEDAT = new Sort('created_at');
        }
        return self::$CREATEDAT;
    }
    public static function STARTEDAT(): Sort
    {
        if (!isset(self::$STARTEDAT)) {
            self::$STARTEDAT = new Sort('started_at');
        }
        return self::$STARTEDAT;
    }
    public static function DURATION(): Sort
    {
        if (!isset(self::$DURATION)) {
            self::$DURATION = new Sort('duration');
        }
        return self::$DURATION;
    }
}
