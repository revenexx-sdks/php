<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SitesCreateAdapter implements JsonSerializable
{
    private static SitesCreateAdapter $STATIC;
    private static SitesCreateAdapter $SSR;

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

    public static function STATIC(): SitesCreateAdapter
    {
        if (!isset(self::$STATIC)) {
            self::$STATIC = new SitesCreateAdapter('static');
        }
        return self::$STATIC;
    }
    public static function SSR(): SitesCreateAdapter
    {
        if (!isset(self::$SSR)) {
            self::$SSR = new SitesCreateAdapter('ssr');
        }
        return self::$SSR;
    }
}
