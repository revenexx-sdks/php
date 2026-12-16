<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PromotionEndedReach implements JsonSerializable
{
    private static PromotionEndedReach $AUTOMATIC;
    private static PromotionEndedReach $CODE;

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

    public static function AUTOMATIC(): PromotionEndedReach
    {
        if (!isset(self::$AUTOMATIC)) {
            self::$AUTOMATIC = new PromotionEndedReach('automatic');
        }
        return self::$AUTOMATIC;
    }
    public static function CODE(): PromotionEndedReach
    {
        if (!isset(self::$CODE)) {
            self::$CODE = new PromotionEndedReach('code');
        }
        return self::$CODE;
    }
}
