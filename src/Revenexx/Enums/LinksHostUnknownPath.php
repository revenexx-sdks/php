<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LinksHostUnknownPath implements JsonSerializable
{
    private static LinksHostUnknownPath $REDIRECTROOT;
    private static LinksHostUnknownPath $NOTFOUND;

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

    public static function REDIRECTROOT(): LinksHostUnknownPath
    {
        if (!isset(self::$REDIRECTROOT)) {
            self::$REDIRECTROOT = new LinksHostUnknownPath('redirect_root');
        }
        return self::$REDIRECTROOT;
    }
    public static function NOTFOUND(): LinksHostUnknownPath
    {
        if (!isset(self::$NOTFOUND)) {
            self::$NOTFOUND = new LinksHostUnknownPath('not_found');
        }
        return self::$NOTFOUND;
    }
}
