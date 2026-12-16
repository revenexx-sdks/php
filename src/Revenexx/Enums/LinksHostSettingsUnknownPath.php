<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LinksHostSettingsUnknownPath implements JsonSerializable
{
    private static LinksHostSettingsUnknownPath $REDIRECTROOT;
    private static LinksHostSettingsUnknownPath $NOTFOUND;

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

    public static function REDIRECTROOT(): LinksHostSettingsUnknownPath
    {
        if (!isset(self::$REDIRECTROOT)) {
            self::$REDIRECTROOT = new LinksHostSettingsUnknownPath('redirect_root');
        }
        return self::$REDIRECTROOT;
    }
    public static function NOTFOUND(): LinksHostSettingsUnknownPath
    {
        if (!isset(self::$NOTFOUND)) {
            self::$NOTFOUND = new LinksHostSettingsUnknownPath('not_found');
        }
        return self::$NOTFOUND;
    }
}
