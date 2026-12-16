<?php

namespace Revenexx\Enums;

use JsonSerializable;

class Scope implements JsonSerializable
{
    private static Scope $ALL;
    private static Scope $CAMPAIGNS;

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

    public static function ALL(): Scope
    {
        if (!isset(self::$ALL)) {
            self::$ALL = new Scope('all');
        }
        return self::$ALL;
    }
    public static function CAMPAIGNS(): Scope
    {
        if (!isset(self::$CAMPAIGNS)) {
            self::$CAMPAIGNS = new Scope('campaigns');
        }
        return self::$CAMPAIGNS;
    }
}
