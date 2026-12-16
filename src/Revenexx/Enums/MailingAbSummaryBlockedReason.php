<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MailingAbSummaryBlockedReason implements JsonSerializable
{
    private static MailingAbSummaryBlockedReason $NOCAMPAIGN;
    private static MailingAbSummaryBlockedReason $REVENUEUNAVAILABLE;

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

    public static function NOCAMPAIGN(): MailingAbSummaryBlockedReason
    {
        if (!isset(self::$NOCAMPAIGN)) {
            self::$NOCAMPAIGN = new MailingAbSummaryBlockedReason('no_campaign');
        }
        return self::$NOCAMPAIGN;
    }
    public static function REVENUEUNAVAILABLE(): MailingAbSummaryBlockedReason
    {
        if (!isset(self::$REVENUEUNAVAILABLE)) {
            self::$REVENUEUNAVAILABLE = new MailingAbSummaryBlockedReason('revenue_unavailable');
        }
        return self::$REVENUEUNAVAILABLE;
    }
}
