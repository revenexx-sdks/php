<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SalesRepsRolesListScope implements JsonSerializable
{
    private static SalesRepsRolesListScope $OWN;
    private static SalesRepsRolesListScope $TEAM;
    private static SalesRepsRolesListScope $ALL;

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

    public static function OWN(): SalesRepsRolesListScope
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new SalesRepsRolesListScope('own');
        }
        return self::$OWN;
    }
    public static function TEAM(): SalesRepsRolesListScope
    {
        if (!isset(self::$TEAM)) {
            self::$TEAM = new SalesRepsRolesListScope('team');
        }
        return self::$TEAM;
    }
    public static function ALL(): SalesRepsRolesListScope
    {
        if (!isset(self::$ALL)) {
            self::$ALL = new SalesRepsRolesListScope('all');
        }
        return self::$ALL;
    }
}
