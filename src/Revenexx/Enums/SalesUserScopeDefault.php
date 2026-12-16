<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SalesUserScopeDefault implements JsonSerializable
{
    private static SalesUserScopeDefault $OWN;
    private static SalesUserScopeDefault $TEAM;
    private static SalesUserScopeDefault $ALL;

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

    public static function OWN(): SalesUserScopeDefault
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new SalesUserScopeDefault('own');
        }
        return self::$OWN;
    }
    public static function TEAM(): SalesUserScopeDefault
    {
        if (!isset(self::$TEAM)) {
            self::$TEAM = new SalesUserScopeDefault('team');
        }
        return self::$TEAM;
    }
    public static function ALL(): SalesUserScopeDefault
    {
        if (!isset(self::$ALL)) {
            self::$ALL = new SalesUserScopeDefault('all');
        }
        return self::$ALL;
    }
}
