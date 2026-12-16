<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PromotionReleaseResultReason implements JsonSerializable
{
    private static PromotionReleaseResultReason $CARTRELEASED;
    private static PromotionReleaseResultReason $ORDERCANCELLED;
    private static PromotionReleaseResultReason $RETURNED;
    private static PromotionReleaseResultReason $EXPIRED;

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

    public static function CARTRELEASED(): PromotionReleaseResultReason
    {
        if (!isset(self::$CARTRELEASED)) {
            self::$CARTRELEASED = new PromotionReleaseResultReason('cart_released');
        }
        return self::$CARTRELEASED;
    }
    public static function ORDERCANCELLED(): PromotionReleaseResultReason
    {
        if (!isset(self::$ORDERCANCELLED)) {
            self::$ORDERCANCELLED = new PromotionReleaseResultReason('order_cancelled');
        }
        return self::$ORDERCANCELLED;
    }
    public static function RETURNED(): PromotionReleaseResultReason
    {
        if (!isset(self::$RETURNED)) {
            self::$RETURNED = new PromotionReleaseResultReason('returned');
        }
        return self::$RETURNED;
    }
    public static function EXPIRED(): PromotionReleaseResultReason
    {
        if (!isset(self::$EXPIRED)) {
            self::$EXPIRED = new PromotionReleaseResultReason('expired');
        }
        return self::$EXPIRED;
    }
}
