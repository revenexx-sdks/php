<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MarketingConsentsChannel implements JsonSerializable
{
    private static MarketingConsentsChannel $EMAIL;
    private static MarketingConsentsChannel $SMS;
    private static MarketingConsentsChannel $WHATSAPP;
    private static MarketingConsentsChannel $PUSH;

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

    public static function EMAIL(): MarketingConsentsChannel
    {
        if (!isset(self::$EMAIL)) {
            self::$EMAIL = new MarketingConsentsChannel('email');
        }
        return self::$EMAIL;
    }
    public static function SMS(): MarketingConsentsChannel
    {
        if (!isset(self::$SMS)) {
            self::$SMS = new MarketingConsentsChannel('sms');
        }
        return self::$SMS;
    }
    public static function WHATSAPP(): MarketingConsentsChannel
    {
        if (!isset(self::$WHATSAPP)) {
            self::$WHATSAPP = new MarketingConsentsChannel('whatsapp');
        }
        return self::$WHATSAPP;
    }
    public static function PUSH(): MarketingConsentsChannel
    {
        if (!isset(self::$PUSH)) {
            self::$PUSH = new MarketingConsentsChannel('push');
        }
        return self::$PUSH;
    }
}
