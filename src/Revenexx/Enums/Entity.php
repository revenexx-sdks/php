<?php

namespace Revenexx\Enums;

use JsonSerializable;

class Entity implements JsonSerializable
{
    private static Entity $LEGALENTITY;
    private static Entity $BRANDPROFILE;
    private static Entity $CERTIFICATE;
    private static Entity $TENANTPROFILE;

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

    public static function LEGALENTITY(): Entity
    {
        if (!isset(self::$LEGALENTITY)) {
            self::$LEGALENTITY = new Entity('legal_entity');
        }
        return self::$LEGALENTITY;
    }
    public static function BRANDPROFILE(): Entity
    {
        if (!isset(self::$BRANDPROFILE)) {
            self::$BRANDPROFILE = new Entity('brand_profile');
        }
        return self::$BRANDPROFILE;
    }
    public static function CERTIFICATE(): Entity
    {
        if (!isset(self::$CERTIFICATE)) {
            self::$CERTIFICATE = new Entity('certificate');
        }
        return self::$CERTIFICATE;
    }
    public static function TENANTPROFILE(): Entity
    {
        if (!isset(self::$TENANTPROFILE)) {
            self::$TENANTPROFILE = new Entity('tenant_profile');
        }
        return self::$TENANTPROFILE;
    }
}
