<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PromotionCopyReturnBehaviour implements JsonSerializable
{
    private static PromotionCopyReturnBehaviour $REVERSEPROPORTIONALLY;
    private static PromotionCopyReturnBehaviour $REEVALUATE;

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

    public static function REVERSEPROPORTIONALLY(): PromotionCopyReturnBehaviour
    {
        if (!isset(self::$REVERSEPROPORTIONALLY)) {
            self::$REVERSEPROPORTIONALLY = new PromotionCopyReturnBehaviour('reverse_proportionally');
        }
        return self::$REVERSEPROPORTIONALLY;
    }
    public static function REEVALUATE(): PromotionCopyReturnBehaviour
    {
        if (!isset(self::$REEVALUATE)) {
            self::$REEVALUATE = new PromotionCopyReturnBehaviour('reevaluate');
        }
        return self::$REEVALUATE;
    }
}
