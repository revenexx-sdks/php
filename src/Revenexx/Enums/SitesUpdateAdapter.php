<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SitesUpdateAdapter implements JsonSerializable
{
    private static SitesUpdateAdapter $STATIC;
    private static SitesUpdateAdapter $SSR;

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

    public static function STATIC(): SitesUpdateAdapter
    {
        if (!isset(self::$STATIC)) {
            self::$STATIC = new SitesUpdateAdapter('static');
        }
        return self::$STATIC;
    }
    public static function SSR(): SitesUpdateAdapter
    {
        if (!isset(self::$SSR)) {
            self::$SSR = new SitesUpdateAdapter('ssr');
        }
        return self::$SSR;
    }
}
