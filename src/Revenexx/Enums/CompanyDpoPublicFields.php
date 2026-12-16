<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CompanyDpoPublicFields implements JsonSerializable
{
    private static CompanyDpoPublicFields $NAME;
    private static CompanyDpoPublicFields $ORGANISATION;
    private static CompanyDpoPublicFields $EMAIL;
    private static CompanyDpoPublicFields $PHONE;
    private static CompanyDpoPublicFields $POSTALADDRESS;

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

    public static function NAME(): CompanyDpoPublicFields
    {
        if (!isset(self::$NAME)) {
            self::$NAME = new CompanyDpoPublicFields('name');
        }
        return self::$NAME;
    }
    public static function ORGANISATION(): CompanyDpoPublicFields
    {
        if (!isset(self::$ORGANISATION)) {
            self::$ORGANISATION = new CompanyDpoPublicFields('organisation');
        }
        return self::$ORGANISATION;
    }
    public static function EMAIL(): CompanyDpoPublicFields
    {
        if (!isset(self::$EMAIL)) {
            self::$EMAIL = new CompanyDpoPublicFields('email');
        }
        return self::$EMAIL;
    }
    public static function PHONE(): CompanyDpoPublicFields
    {
        if (!isset(self::$PHONE)) {
            self::$PHONE = new CompanyDpoPublicFields('phone');
        }
        return self::$PHONE;
    }
    public static function POSTALADDRESS(): CompanyDpoPublicFields
    {
        if (!isset(self::$POSTALADDRESS)) {
            self::$POSTALADDRESS = new CompanyDpoPublicFields('postal_address');
        }
        return self::$POSTALADDRESS;
    }
}
