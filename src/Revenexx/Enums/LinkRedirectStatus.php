<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LinkRedirectStatus implements JsonSerializable
{
    private static LinkRedirectStatus $_301;
    private static LinkRedirectStatus $_302;

    private string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public function jsonSerialize(): string
    {
        return $this->value;
    }

    public static function _301(): LinkRedirectStatus
    {
        if (!isset(self::$_301)) {
            self::$_301 = new LinkRedirectStatus('301');
        }
        return self::$_301;
    }
    public static function _302(): LinkRedirectStatus
    {
        if (!isset(self::$_302)) {
            self::$_302 = new LinkRedirectStatus('302');
        }
        return self::$_302;
    }
}
