<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CompanyDpoAppointed implements JsonSerializable
{
    private static CompanyDpoAppointed $EXTERNAL;
    private static CompanyDpoAppointed $INTERNAL;
    private static CompanyDpoAppointed $NONE;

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

    public static function EXTERNAL(): CompanyDpoAppointed
    {
        if (!isset(self::$EXTERNAL)) {
            self::$EXTERNAL = new CompanyDpoAppointed('external');
        }
        return self::$EXTERNAL;
    }
    public static function INTERNAL(): CompanyDpoAppointed
    {
        if (!isset(self::$INTERNAL)) {
            self::$INTERNAL = new CompanyDpoAppointed('internal');
        }
        return self::$INTERNAL;
    }
    public static function NONE(): CompanyDpoAppointed
    {
        if (!isset(self::$NONE)) {
            self::$NONE = new CompanyDpoAppointed('none');
        }
        return self::$NONE;
    }
}
