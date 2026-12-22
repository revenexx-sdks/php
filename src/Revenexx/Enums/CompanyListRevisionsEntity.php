<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CompanyListRevisionsEntity implements JsonSerializable
{
    private static CompanyListRevisionsEntity $LEGALENTITY;
    private static CompanyListRevisionsEntity $BRANDPROFILE;
    private static CompanyListRevisionsEntity $CERTIFICATE;
    private static CompanyListRevisionsEntity $TENANTPROFILE;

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

    public static function LEGALENTITY(): CompanyListRevisionsEntity
    {
        if (!isset(self::$LEGALENTITY)) {
            self::$LEGALENTITY = new CompanyListRevisionsEntity('legal_entity');
        }
        return self::$LEGALENTITY;
    }
    public static function BRANDPROFILE(): CompanyListRevisionsEntity
    {
        if (!isset(self::$BRANDPROFILE)) {
            self::$BRANDPROFILE = new CompanyListRevisionsEntity('brand_profile');
        }
        return self::$BRANDPROFILE;
    }
    public static function CERTIFICATE(): CompanyListRevisionsEntity
    {
        if (!isset(self::$CERTIFICATE)) {
            self::$CERTIFICATE = new CompanyListRevisionsEntity('certificate');
        }
        return self::$CERTIFICATE;
    }
    public static function TENANTPROFILE(): CompanyListRevisionsEntity
    {
        if (!isset(self::$TENANTPROFILE)) {
            self::$TENANTPROFILE = new CompanyListRevisionsEntity('tenant_profile');
        }
        return self::$TENANTPROFILE;
    }
}
