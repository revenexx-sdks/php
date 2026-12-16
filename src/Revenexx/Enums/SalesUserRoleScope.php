<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SalesUserRoleScope implements JsonSerializable
{
    private static SalesUserRoleScope $OWN;
    private static SalesUserRoleScope $TEAM;
    private static SalesUserRoleScope $ALL;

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

    public static function OWN(): SalesUserRoleScope
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new SalesUserRoleScope('own');
        }
        return self::$OWN;
    }
    public static function TEAM(): SalesUserRoleScope
    {
        if (!isset(self::$TEAM)) {
            self::$TEAM = new SalesUserRoleScope('team');
        }
        return self::$TEAM;
    }
    public static function ALL(): SalesUserRoleScope
    {
        if (!isset(self::$ALL)) {
            self::$ALL = new SalesUserRoleScope('all');
        }
        return self::$ALL;
    }
}
