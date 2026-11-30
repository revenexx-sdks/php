<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LinkInputRedirectStatus implements JsonSerializable
{
    private static LinkInputRedirectStatus $_301;
    private static LinkInputRedirectStatus $_302;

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

    public static function _301(): LinkInputRedirectStatus
    {
        if (!isset(self::$_301)) {
            self::$_301 = new LinkInputRedirectStatus('301');
        }
        return self::$_301;
    }
    public static function _302(): LinkInputRedirectStatus
    {
        if (!isset(self::$_302)) {
            self::$_302 = new LinkInputRedirectStatus('302');
        }
        return self::$_302;
    }
}
