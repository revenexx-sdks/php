<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PromotionCopyConditionMatch implements JsonSerializable
{
    private static PromotionCopyConditionMatch $ALL;
    private static PromotionCopyConditionMatch $ANY;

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

    public static function ALL(): PromotionCopyConditionMatch
    {
        if (!isset(self::$ALL)) {
            self::$ALL = new PromotionCopyConditionMatch('all');
        }
        return self::$ALL;
    }
    public static function ANY(): PromotionCopyConditionMatch
    {
        if (!isset(self::$ANY)) {
            self::$ANY = new PromotionCopyConditionMatch('any');
        }
        return self::$ANY;
    }
}
