<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PromotionEndedConditionMatch implements JsonSerializable
{
    private static PromotionEndedConditionMatch $ALL;
    private static PromotionEndedConditionMatch $ANY;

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

    public static function ALL(): PromotionEndedConditionMatch
    {
        if (!isset(self::$ALL)) {
            self::$ALL = new PromotionEndedConditionMatch('all');
        }
        return self::$ALL;
    }
    public static function ANY(): PromotionEndedConditionMatch
    {
        if (!isset(self::$ANY)) {
            self::$ANY = new PromotionEndedConditionMatch('any');
        }
        return self::$ANY;
    }
}
