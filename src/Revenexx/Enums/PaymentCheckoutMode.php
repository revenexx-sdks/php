<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PaymentCheckoutMode implements JsonSerializable
{
    private static PaymentCheckoutMode $EMBEDDED;
    private static PaymentCheckoutMode $HOSTED;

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

    public static function EMBEDDED(): PaymentCheckoutMode
    {
        if (!isset(self::$EMBEDDED)) {
            self::$EMBEDDED = new PaymentCheckoutMode('embedded');
        }
        return self::$EMBEDDED;
    }
    public static function HOSTED(): PaymentCheckoutMode
    {
        if (!isset(self::$HOSTED)) {
            self::$HOSTED = new PaymentCheckoutMode('hosted');
        }
        return self::$HOSTED;
    }
}
