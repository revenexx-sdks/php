<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PromotionCopyReach implements JsonSerializable
{
    private static PromotionCopyReach $AUTOMATIC;
    private static PromotionCopyReach $CODE;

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

    public static function AUTOMATIC(): PromotionCopyReach
    {
        if (!isset(self::$AUTOMATIC)) {
            self::$AUTOMATIC = new PromotionCopyReach('automatic');
        }
        return self::$AUTOMATIC;
    }
    public static function CODE(): PromotionCopyReach
    {
        if (!isset(self::$CODE)) {
            self::$CODE = new PromotionCopyReach('code');
        }
        return self::$CODE;
    }
}
