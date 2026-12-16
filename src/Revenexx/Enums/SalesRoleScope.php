<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SalesRoleScope implements JsonSerializable
{
    private static SalesRoleScope $OWN;
    private static SalesRoleScope $TEAM;
    private static SalesRoleScope $ALL;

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

    public static function OWN(): SalesRoleScope
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new SalesRoleScope('own');
        }
        return self::$OWN;
    }
    public static function TEAM(): SalesRoleScope
    {
        if (!isset(self::$TEAM)) {
            self::$TEAM = new SalesRoleScope('team');
        }
        return self::$TEAM;
    }
    public static function ALL(): SalesRoleScope
    {
        if (!isset(self::$ALL)) {
            self::$ALL = new SalesRoleScope('all');
        }
        return self::$ALL;
    }
}
