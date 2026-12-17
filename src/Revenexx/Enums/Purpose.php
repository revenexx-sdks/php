<?php

namespace Revenexx\Enums;

use JsonSerializable;

class Purpose implements JsonSerializable
{
    private static Purpose $SERVICE;
    private static Purpose $MARKETING;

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

    public static function SERVICE(): Purpose
    {
        if (!isset(self::$SERVICE)) {
            self::$SERVICE = new Purpose('service');
        }
        return self::$SERVICE;
    }
    public static function MARKETING(): Purpose
    {
        if (!isset(self::$MARKETING)) {
            self::$MARKETING = new Purpose('marketing');
        }
        return self::$MARKETING;
    }
}
