<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PromotionsCopyParts implements JsonSerializable
{
    private static PromotionsCopyParts $CONDITIONS;
    private static PromotionsCopyParts $EFFECTS;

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

    public static function CONDITIONS(): PromotionsCopyParts
    {
        if (!isset(self::$CONDITIONS)) {
            self::$CONDITIONS = new PromotionsCopyParts('conditions');
        }
        return self::$CONDITIONS;
    }
    public static function EFFECTS(): PromotionsCopyParts
    {
        if (!isset(self::$EFFECTS)) {
            self::$EFFECTS = new PromotionsCopyParts('effects');
        }
        return self::$EFFECTS;
    }
}
