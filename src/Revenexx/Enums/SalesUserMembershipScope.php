<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SalesUserMembershipScope implements JsonSerializable
{
    private static SalesUserMembershipScope $OWN;
    private static SalesUserMembershipScope $TEAM;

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

    public static function OWN(): SalesUserMembershipScope
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new SalesUserMembershipScope('own');
        }
        return self::$OWN;
    }
    public static function TEAM(): SalesUserMembershipScope
    {
        if (!isset(self::$TEAM)) {
            self::$TEAM = new SalesUserMembershipScope('team');
        }
        return self::$TEAM;
    }
}
