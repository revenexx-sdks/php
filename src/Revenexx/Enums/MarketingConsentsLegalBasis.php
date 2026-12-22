<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MarketingConsentsLegalBasis implements JsonSerializable
{
    private static MarketingConsentsLegalBasis $CONSENTDOI;
    private static MarketingConsentsLegalBasis $CONSENTSINGLE;
    private static MarketingConsentsLegalBasis $EXISTINGCUSTOMER;
    private static MarketingConsentsLegalBasis $CONTRACT;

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

    public static function CONSENTDOI(): MarketingConsentsLegalBasis
    {
        if (!isset(self::$CONSENTDOI)) {
            self::$CONSENTDOI = new MarketingConsentsLegalBasis('consent_doi');
        }
        return self::$CONSENTDOI;
    }
    public static function CONSENTSINGLE(): MarketingConsentsLegalBasis
    {
        if (!isset(self::$CONSENTSINGLE)) {
            self::$CONSENTSINGLE = new MarketingConsentsLegalBasis('consent_single');
        }
        return self::$CONSENTSINGLE;
    }
    public static function EXISTINGCUSTOMER(): MarketingConsentsLegalBasis
    {
        if (!isset(self::$EXISTINGCUSTOMER)) {
            self::$EXISTINGCUSTOMER = new MarketingConsentsLegalBasis('existing_customer');
        }
        return self::$EXISTINGCUSTOMER;
    }
    public static function CONTRACT(): MarketingConsentsLegalBasis
    {
        if (!isset(self::$CONTRACT)) {
            self::$CONTRACT = new MarketingConsentsLegalBasis('contract');
        }
        return self::$CONTRACT;
    }
}
