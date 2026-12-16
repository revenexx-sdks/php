<?php

namespace Revenexx\Enums;

use JsonSerializable;

class RepWorklistScope implements JsonSerializable
{
    private static RepWorklistScope $OWN;
    private static RepWorklistScope $TEAM;
    private static RepWorklistScope $ALL;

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

    public static function OWN(): RepWorklistScope
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new RepWorklistScope('own');
        }
        return self::$OWN;
    }
    public static function TEAM(): RepWorklistScope
    {
        if (!isset(self::$TEAM)) {
            self::$TEAM = new RepWorklistScope('team');
        }
        return self::$TEAM;
    }
    public static function ALL(): RepWorklistScope
    {
        if (!isset(self::$ALL)) {
            self::$ALL = new RepWorklistScope('all');
        }
        return self::$ALL;
    }
}
