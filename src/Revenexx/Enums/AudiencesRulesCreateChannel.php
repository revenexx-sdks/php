<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AudiencesRulesCreateChannel implements JsonSerializable
{
    private static AudiencesRulesCreateChannel $EMAIL;
    private static AudiencesRulesCreateChannel $SMS;
    private static AudiencesRulesCreateChannel $WHATSAPP;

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

    public static function EMAIL(): AudiencesRulesCreateChannel
    {
        if (!isset(self::$EMAIL)) {
            self::$EMAIL = new AudiencesRulesCreateChannel('email');
        }
        return self::$EMAIL;
    }
    public static function SMS(): AudiencesRulesCreateChannel
    {
        if (!isset(self::$SMS)) {
            self::$SMS = new AudiencesRulesCreateChannel('sms');
        }
        return self::$SMS;
    }
    public static function WHATSAPP(): AudiencesRulesCreateChannel
    {
        if (!isset(self::$WHATSAPP)) {
            self::$WHATSAPP = new AudiencesRulesCreateChannel('whatsapp');
        }
        return self::$WHATSAPP;
    }
}
