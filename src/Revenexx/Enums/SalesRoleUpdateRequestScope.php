<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SalesRoleUpdateRequestScope implements JsonSerializable
{
    private static SalesRoleUpdateRequestScope $OWN;
    private static SalesRoleUpdateRequestScope $TEAM;
    private static SalesRoleUpdateRequestScope $ALL;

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

    public static function OWN(): SalesRoleUpdateRequestScope
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new SalesRoleUpdateRequestScope('own');
        }
        return self::$OWN;
    }
    public static function TEAM(): SalesRoleUpdateRequestScope
    {
        if (!isset(self::$TEAM)) {
            self::$TEAM = new SalesRoleUpdateRequestScope('team');
        }
        return self::$TEAM;
    }
    public static function ALL(): SalesRoleUpdateRequestScope
    {
        if (!isset(self::$ALL)) {
            self::$ALL = new SalesRoleUpdateRequestScope('all');
        }
        return self::$ALL;
    }
}
