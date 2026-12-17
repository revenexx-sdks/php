<?php

namespace Revenexx\Enums;

use JsonSerializable;

class InboxEntryPurpose implements JsonSerializable
{
    private static InboxEntryPurpose $SERVICE;
    private static InboxEntryPurpose $MARKETING;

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

    public static function SERVICE(): InboxEntryPurpose
    {
        if (!isset(self::$SERVICE)) {
            self::$SERVICE = new InboxEntryPurpose('service');
        }
        return self::$SERVICE;
    }
    public static function MARKETING(): InboxEntryPurpose
    {
        if (!isset(self::$MARKETING)) {
            self::$MARKETING = new InboxEntryPurpose('marketing');
        }
        return self::$MARKETING;
    }
}
