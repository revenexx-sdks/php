<?php

namespace Revenexx\Enums;

use JsonSerializable;

class RepLoginChangeReason implements JsonSerializable
{
    private static RepLoginChangeReason $CUSTOMERSUNREACHABLE;
    private static RepLoginChangeReason $IDENTITYUNAVAILABLE;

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

    public static function CUSTOMERSUNREACHABLE(): RepLoginChangeReason
    {
        if (!isset(self::$CUSTOMERSUNREACHABLE)) {
            self::$CUSTOMERSUNREACHABLE = new RepLoginChangeReason('customers_unreachable');
        }
        return self::$CUSTOMERSUNREACHABLE;
    }
    public static function IDENTITYUNAVAILABLE(): RepLoginChangeReason
    {
        if (!isset(self::$IDENTITYUNAVAILABLE)) {
            self::$IDENTITYUNAVAILABLE = new RepLoginChangeReason('identity_unavailable');
        }
        return self::$IDENTITYUNAVAILABLE;
    }
}
