<?php

namespace Revenexx\Enums;

use JsonSerializable;

class RepActLanding implements JsonSerializable
{
    private static RepActLanding $HOME;
    private static RepActLanding $QUICKORDER;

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

    public static function HOME(): RepActLanding
    {
        if (!isset(self::$HOME)) {
            self::$HOME = new RepActLanding('home');
        }
        return self::$HOME;
    }
    public static function QUICKORDER(): RepActLanding
    {
        if (!isset(self::$QUICKORDER)) {
            self::$QUICKORDER = new RepActLanding('quick_order');
        }
        return self::$QUICKORDER;
    }
}
