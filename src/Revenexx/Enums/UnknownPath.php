<?php

namespace Revenexx\Enums;

use JsonSerializable;

class UnknownPath implements JsonSerializable
{
    private static UnknownPath $REDIRECTROOT;
    private static UnknownPath $NOTFOUND;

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

    public static function REDIRECTROOT(): UnknownPath
    {
        if (!isset(self::$REDIRECTROOT)) {
            self::$REDIRECTROOT = new UnknownPath('redirect_root');
        }
        return self::$REDIRECTROOT;
    }
    public static function NOTFOUND(): UnknownPath
    {
        if (!isset(self::$NOTFOUND)) {
            self::$NOTFOUND = new UnknownPath('not_found');
        }
        return self::$NOTFOUND;
    }
}
