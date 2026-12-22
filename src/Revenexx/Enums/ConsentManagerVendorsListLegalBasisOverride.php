<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ConsentManagerVendorsListLegalBasisOverride implements JsonSerializable
{
    private static ConsentManagerVendorsListLegalBasisOverride $CONSENT;
    private static ConsentManagerVendorsListLegalBasisOverride $LEGITIMATEINTEREST;
    private static ConsentManagerVendorsListLegalBasisOverride $NECESSARY;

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

    public static function CONSENT(): ConsentManagerVendorsListLegalBasisOverride
    {
        if (!isset(self::$CONSENT)) {
            self::$CONSENT = new ConsentManagerVendorsListLegalBasisOverride('consent');
        }
        return self::$CONSENT;
    }
    public static function LEGITIMATEINTEREST(): ConsentManagerVendorsListLegalBasisOverride
    {
        if (!isset(self::$LEGITIMATEINTEREST)) {
            self::$LEGITIMATEINTEREST = new ConsentManagerVendorsListLegalBasisOverride('legitimate_interest');
        }
        return self::$LEGITIMATEINTEREST;
    }
    public static function NECESSARY(): ConsentManagerVendorsListLegalBasisOverride
    {
        if (!isset(self::$NECESSARY)) {
            self::$NECESSARY = new ConsentManagerVendorsListLegalBasisOverride('necessary');
        }
        return self::$NECESSARY;
    }
}
