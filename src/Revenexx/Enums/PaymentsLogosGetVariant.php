<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PaymentsLogosGetVariant implements JsonSerializable
{
    private static PaymentsLogosGetVariant $LOGO;
    private static PaymentsLogosGetVariant $SYMBOL;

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

    public static function LOGO(): PaymentsLogosGetVariant
    {
        if (!isset(self::$LOGO)) {
            self::$LOGO = new PaymentsLogosGetVariant('logo');
        }
        return self::$LOGO;
    }
    public static function SYMBOL(): PaymentsLogosGetVariant
    {
        if (!isset(self::$SYMBOL)) {
            self::$SYMBOL = new PaymentsLogosGetVariant('symbol');
        }
        return self::$SYMBOL;
    }
}
