<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CompanyUsageKind implements JsonSerializable
{
    private static CompanyUsageKind $SUBTENANT;
    private static CompanyUsageKind $LEGALENTITY;
    private static CompanyUsageKind $CERTIFICATE;
    private static CompanyUsageKind $MARKET;
    private static CompanyUsageKind $DOMAIN;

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

    public static function SUBTENANT(): CompanyUsageKind
    {
        if (!isset(self::$SUBTENANT)) {
            self::$SUBTENANT = new CompanyUsageKind('sub_tenant');
        }
        return self::$SUBTENANT;
    }
    public static function LEGALENTITY(): CompanyUsageKind
    {
        if (!isset(self::$LEGALENTITY)) {
            self::$LEGALENTITY = new CompanyUsageKind('legal_entity');
        }
        return self::$LEGALENTITY;
    }
    public static function CERTIFICATE(): CompanyUsageKind
    {
        if (!isset(self::$CERTIFICATE)) {
            self::$CERTIFICATE = new CompanyUsageKind('certificate');
        }
        return self::$CERTIFICATE;
    }
    public static function MARKET(): CompanyUsageKind
    {
        if (!isset(self::$MARKET)) {
            self::$MARKET = new CompanyUsageKind('market');
        }
        return self::$MARKET;
    }
    public static function DOMAIN(): CompanyUsageKind
    {
        if (!isset(self::$DOMAIN)) {
            self::$DOMAIN = new CompanyUsageKind('domain');
        }
        return self::$DOMAIN;
    }
}
