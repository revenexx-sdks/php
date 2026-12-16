<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CompanyRevisionEntity implements JsonSerializable
{
    private static CompanyRevisionEntity $LEGALENTITY;
    private static CompanyRevisionEntity $BRANDPROFILE;
    private static CompanyRevisionEntity $CERTIFICATE;
    private static CompanyRevisionEntity $TENANTPROFILE;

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

    public static function LEGALENTITY(): CompanyRevisionEntity
    {
        if (!isset(self::$LEGALENTITY)) {
            self::$LEGALENTITY = new CompanyRevisionEntity('legal_entity');
        }
        return self::$LEGALENTITY;
    }
    public static function BRANDPROFILE(): CompanyRevisionEntity
    {
        if (!isset(self::$BRANDPROFILE)) {
            self::$BRANDPROFILE = new CompanyRevisionEntity('brand_profile');
        }
        return self::$BRANDPROFILE;
    }
    public static function CERTIFICATE(): CompanyRevisionEntity
    {
        if (!isset(self::$CERTIFICATE)) {
            self::$CERTIFICATE = new CompanyRevisionEntity('certificate');
        }
        return self::$CERTIFICATE;
    }
    public static function TENANTPROFILE(): CompanyRevisionEntity
    {
        if (!isset(self::$TENANTPROFILE)) {
            self::$TENANTPROFILE = new CompanyRevisionEntity('tenant_profile');
        }
        return self::$TENANTPROFILE;
    }
}
