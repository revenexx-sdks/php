<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SalesRoleCreateRequestScope implements JsonSerializable
{
    private static SalesRoleCreateRequestScope $OWN;
    private static SalesRoleCreateRequestScope $TEAM;
    private static SalesRoleCreateRequestScope $ALL;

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

    public static function OWN(): SalesRoleCreateRequestScope
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new SalesRoleCreateRequestScope('own');
        }
        return self::$OWN;
    }
    public static function TEAM(): SalesRoleCreateRequestScope
    {
        if (!isset(self::$TEAM)) {
            self::$TEAM = new SalesRoleCreateRequestScope('team');
        }
        return self::$TEAM;
    }
    public static function ALL(): SalesRoleCreateRequestScope
    {
        if (!isset(self::$ALL)) {
            self::$ALL = new SalesRoleCreateRequestScope('all');
        }
        return self::$ALL;
    }
}
