<?php

namespace Revenexx\Enums;

use JsonSerializable;

class BadgeRuleMatch implements JsonSerializable
{
    private static BadgeRuleMatch $ALL;
    private static BadgeRuleMatch $ANY;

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

    public static function ALL(): BadgeRuleMatch
    {
        if (!isset(self::$ALL)) {
            self::$ALL = new BadgeRuleMatch('all');
        }
        return self::$ALL;
    }
    public static function ANY(): BadgeRuleMatch
    {
        if (!isset(self::$ANY)) {
            self::$ANY = new BadgeRuleMatch('any');
        }
        return self::$ANY;
    }
}
