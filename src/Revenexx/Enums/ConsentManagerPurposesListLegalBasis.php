<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ConsentManagerPurposesListLegalBasis implements JsonSerializable
{
    private static ConsentManagerPurposesListLegalBasis $CONSENT;
    private static ConsentManagerPurposesListLegalBasis $LEGITIMATEINTEREST;
    private static ConsentManagerPurposesListLegalBasis $NECESSARY;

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

    public static function CONSENT(): ConsentManagerPurposesListLegalBasis
    {
        if (!isset(self::$CONSENT)) {
            self::$CONSENT = new ConsentManagerPurposesListLegalBasis('consent');
        }
        return self::$CONSENT;
    }
    public static function LEGITIMATEINTEREST(): ConsentManagerPurposesListLegalBasis
    {
        if (!isset(self::$LEGITIMATEINTEREST)) {
            self::$LEGITIMATEINTEREST = new ConsentManagerPurposesListLegalBasis('legitimate_interest');
        }
        return self::$LEGITIMATEINTEREST;
    }
    public static function NECESSARY(): ConsentManagerPurposesListLegalBasis
    {
        if (!isset(self::$NECESSARY)) {
            self::$NECESSARY = new ConsentManagerPurposesListLegalBasis('necessary');
        }
        return self::$NECESSARY;
    }
}
