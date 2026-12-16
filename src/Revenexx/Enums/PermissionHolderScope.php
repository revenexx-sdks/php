<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PermissionHolderScope implements JsonSerializable
{
    private static PermissionHolderScope $OWN;
    private static PermissionHolderScope $TEAM;
    private static PermissionHolderScope $ALL;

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

    public static function OWN(): PermissionHolderScope
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new PermissionHolderScope('own');
        }
        return self::$OWN;
    }
    public static function TEAM(): PermissionHolderScope
    {
        if (!isset(self::$TEAM)) {
            self::$TEAM = new PermissionHolderScope('team');
        }
        return self::$TEAM;
    }
    public static function ALL(): PermissionHolderScope
    {
        if (!isset(self::$ALL)) {
            self::$ALL = new PermissionHolderScope('all');
        }
        return self::$ALL;
    }
}
