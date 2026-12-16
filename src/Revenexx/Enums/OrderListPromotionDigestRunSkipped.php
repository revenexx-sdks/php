<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OrderListPromotionDigestRunSkipped implements JsonSerializable
{
    private static OrderListPromotionDigestRunSkipped $NOTEMPLATE;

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

    public static function NOTEMPLATE(): OrderListPromotionDigestRunSkipped
    {
        if (!isset(self::$NOTEMPLATE)) {
            self::$NOTEMPLATE = new OrderListPromotionDigestRunSkipped('no_template');
        }
        return self::$NOTEMPLATE;
    }
}
