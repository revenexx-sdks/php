<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MailingAbBlockedReason implements JsonSerializable
{
    private static MailingAbBlockedReason $NOCAMPAIGN;
    private static MailingAbBlockedReason $REVENUEUNAVAILABLE;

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

    public static function NOCAMPAIGN(): MailingAbBlockedReason
    {
        if (!isset(self::$NOCAMPAIGN)) {
            self::$NOCAMPAIGN = new MailingAbBlockedReason('no_campaign');
        }
        return self::$NOCAMPAIGN;
    }
    public static function REVENUEUNAVAILABLE(): MailingAbBlockedReason
    {
        if (!isset(self::$REVENUEUNAVAILABLE)) {
            self::$REVENUEUNAVAILABLE = new MailingAbBlockedReason('revenue_unavailable');
        }
        return self::$REVENUEUNAVAILABLE;
    }
}
