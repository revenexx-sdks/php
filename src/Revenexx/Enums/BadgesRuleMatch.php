<?php

namespace Revenexx\Enums;

use JsonSerializable;

class BadgesRuleMatch implements JsonSerializable
{
    private static BadgesRuleMatch $ALL;
    private static BadgesRuleMatch $ANY;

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

    public static function ALL(): BadgesRuleMatch
    {
        if (!isset(self::$ALL)) {
            self::$ALL = new BadgesRuleMatch('all');
        }
        return self::$ALL;
    }
    public static function ANY(): BadgesRuleMatch
    {
        if (!isset(self::$ANY)) {
            self::$ANY = new BadgesRuleMatch('any');
        }
        return self::$ANY;
    }
}
