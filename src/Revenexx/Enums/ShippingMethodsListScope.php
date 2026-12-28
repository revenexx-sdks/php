<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ShippingMethodsListScope implements JsonSerializable
{
    private static ShippingMethodsListScope $MARKET;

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

    public static function MARKET(): ShippingMethodsListScope
    {
        if (!isset(self::$MARKET)) {
            self::$MARKET = new ShippingMethodsListScope('market');
        }
        return self::$MARKET;
    }
}
