<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MessageWritePurpose implements JsonSerializable
{
    private static MessageWritePurpose $SERVICE;
    private static MessageWritePurpose $MARKETING;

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

    public static function SERVICE(): MessageWritePurpose
    {
        if (!isset(self::$SERVICE)) {
            self::$SERVICE = new MessageWritePurpose('service');
        }
        return self::$SERVICE;
    }
    public static function MARKETING(): MessageWritePurpose
    {
        if (!isset(self::$MARKETING)) {
            self::$MARKETING = new MessageWritePurpose('marketing');
        }
        return self::$MARKETING;
    }
}
