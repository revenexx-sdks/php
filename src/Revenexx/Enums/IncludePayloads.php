<?php

namespace Revenexx\Enums;

use JsonSerializable;

class IncludePayloads implements JsonSerializable
{
    private static IncludePayloads $TRUE;
    private static IncludePayloads $FALSE;
    private static IncludePayloads $_1;
    private static IncludePayloads $_0;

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

    public static function TRUE(): IncludePayloads
    {
        if (!isset(self::$TRUE)) {
            self::$TRUE = new IncludePayloads('true');
        }
        return self::$TRUE;
    }
    public static function FALSE(): IncludePayloads
    {
        if (!isset(self::$FALSE)) {
            self::$FALSE = new IncludePayloads('false');
        }
        return self::$FALSE;
    }
    public static function _1(): IncludePayloads
    {
        if (!isset(self::$_1)) {
            self::$_1 = new IncludePayloads('1');
        }
        return self::$_1;
    }
    public static function _0(): IncludePayloads
    {
        if (!isset(self::$_0)) {
            self::$_0 = new IncludePayloads('0');
        }
        return self::$_0;
    }
}
