<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PromotionEndedReturnBehaviour implements JsonSerializable
{
    private static PromotionEndedReturnBehaviour $REVERSEPROPORTIONALLY;
    private static PromotionEndedReturnBehaviour $REEVALUATE;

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

    public static function REVERSEPROPORTIONALLY(): PromotionEndedReturnBehaviour
    {
        if (!isset(self::$REVERSEPROPORTIONALLY)) {
            self::$REVERSEPROPORTIONALLY = new PromotionEndedReturnBehaviour('reverse_proportionally');
        }
        return self::$REVERSEPROPORTIONALLY;
    }
    public static function REEVALUATE(): PromotionEndedReturnBehaviour
    {
        if (!isset(self::$REEVALUATE)) {
            self::$REEVALUATE = new PromotionEndedReturnBehaviour('reevaluate');
        }
        return self::$REEVALUATE;
    }
}
