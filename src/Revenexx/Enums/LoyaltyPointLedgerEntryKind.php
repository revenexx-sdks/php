<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LoyaltyPointLedgerEntryKind implements JsonSerializable
{
    private static LoyaltyPointLedgerEntryKind $EARN;
    private static LoyaltyPointLedgerEntryKind $REDEEM;
    private static LoyaltyPointLedgerEntryKind $EXPIRE;
    private static LoyaltyPointLedgerEntryKind $ADJUST;
    private static LoyaltyPointLedgerEntryKind $REVERSE;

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

    public static function EARN(): LoyaltyPointLedgerEntryKind
    {
        if (!isset(self::$EARN)) {
            self::$EARN = new LoyaltyPointLedgerEntryKind('earn');
        }
        return self::$EARN;
    }
    public static function REDEEM(): LoyaltyPointLedgerEntryKind
    {
        if (!isset(self::$REDEEM)) {
            self::$REDEEM = new LoyaltyPointLedgerEntryKind('redeem');
        }
        return self::$REDEEM;
    }
    public static function EXPIRE(): LoyaltyPointLedgerEntryKind
    {
        if (!isset(self::$EXPIRE)) {
            self::$EXPIRE = new LoyaltyPointLedgerEntryKind('expire');
        }
        return self::$EXPIRE;
    }
    public static function ADJUST(): LoyaltyPointLedgerEntryKind
    {
        if (!isset(self::$ADJUST)) {
            self::$ADJUST = new LoyaltyPointLedgerEntryKind('adjust');
        }
        return self::$ADJUST;
    }
    public static function REVERSE(): LoyaltyPointLedgerEntryKind
    {
        if (!isset(self::$REVERSE)) {
            self::$REVERSE = new LoyaltyPointLedgerEntryKind('reverse');
        }
        return self::$REVERSE;
    }
}
