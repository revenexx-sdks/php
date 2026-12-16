<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PrincipalResolutionPermissions implements JsonSerializable
{
    private static PrincipalResolutionPermissions $REVENEXXPRICESREAD;
    private static PrincipalResolutionPermissions $REVENEXXCARTSMANAGE;
    private static PrincipalResolutionPermissions $REVENEXXORDERLISTSMANAGE;
    private static PrincipalResolutionPermissions $REVENEXXORDERSCREATE;
    private static PrincipalResolutionPermissions $REVENEXXORDERSREQUEST;
    private static PrincipalResolutionPermissions $REVENEXXORDERSAPPROVE;
    private static PrincipalResolutionPermissions $REVENEXXORDERSREAD;
    private static PrincipalResolutionPermissions $REVENEXXCUSTOMERSADDRESSESMANAGE;
    private static PrincipalResolutionPermissions $REVENEXXCUSTOMERSCONTACTSREAD;
    private static PrincipalResolutionPermissions $REVENEXXCUSTOMERSCONTACTSMANAGE;
    private static PrincipalResolutionPermissions $REVENEXXCUSTOMERSORGANIZATIONSMANAGE;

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

    public static function REVENEXXPRICESREAD(): PrincipalResolutionPermissions
    {
        if (!isset(self::$REVENEXXPRICESREAD)) {
            self::$REVENEXXPRICESREAD = new PrincipalResolutionPermissions('revenexx.prices.read');
        }
        return self::$REVENEXXPRICESREAD;
    }
    public static function REVENEXXCARTSMANAGE(): PrincipalResolutionPermissions
    {
        if (!isset(self::$REVENEXXCARTSMANAGE)) {
            self::$REVENEXXCARTSMANAGE = new PrincipalResolutionPermissions('revenexx.carts.manage');
        }
        return self::$REVENEXXCARTSMANAGE;
    }
    public static function REVENEXXORDERLISTSMANAGE(): PrincipalResolutionPermissions
    {
        if (!isset(self::$REVENEXXORDERLISTSMANAGE)) {
            self::$REVENEXXORDERLISTSMANAGE = new PrincipalResolutionPermissions('revenexx.orderlists.manage');
        }
        return self::$REVENEXXORDERLISTSMANAGE;
    }
    public static function REVENEXXORDERSCREATE(): PrincipalResolutionPermissions
    {
        if (!isset(self::$REVENEXXORDERSCREATE)) {
            self::$REVENEXXORDERSCREATE = new PrincipalResolutionPermissions('revenexx.orders.create');
        }
        return self::$REVENEXXORDERSCREATE;
    }
    public static function REVENEXXORDERSREQUEST(): PrincipalResolutionPermissions
    {
        if (!isset(self::$REVENEXXORDERSREQUEST)) {
            self::$REVENEXXORDERSREQUEST = new PrincipalResolutionPermissions('revenexx.orders.request');
        }
        return self::$REVENEXXORDERSREQUEST;
    }
    public static function REVENEXXORDERSAPPROVE(): PrincipalResolutionPermissions
    {
        if (!isset(self::$REVENEXXORDERSAPPROVE)) {
            self::$REVENEXXORDERSAPPROVE = new PrincipalResolutionPermissions('revenexx.orders.approve');
        }
        return self::$REVENEXXORDERSAPPROVE;
    }
    public static function REVENEXXORDERSREAD(): PrincipalResolutionPermissions
    {
        if (!isset(self::$REVENEXXORDERSREAD)) {
            self::$REVENEXXORDERSREAD = new PrincipalResolutionPermissions('revenexx.orders.read');
        }
        return self::$REVENEXXORDERSREAD;
    }
    public static function REVENEXXCUSTOMERSADDRESSESMANAGE(): PrincipalResolutionPermissions
    {
        if (!isset(self::$REVENEXXCUSTOMERSADDRESSESMANAGE)) {
            self::$REVENEXXCUSTOMERSADDRESSESMANAGE = new PrincipalResolutionPermissions('revenexx.customers.addresses.manage');
        }
        return self::$REVENEXXCUSTOMERSADDRESSESMANAGE;
    }
    public static function REVENEXXCUSTOMERSCONTACTSREAD(): PrincipalResolutionPermissions
    {
        if (!isset(self::$REVENEXXCUSTOMERSCONTACTSREAD)) {
            self::$REVENEXXCUSTOMERSCONTACTSREAD = new PrincipalResolutionPermissions('revenexx.customers.contacts.read');
        }
        return self::$REVENEXXCUSTOMERSCONTACTSREAD;
    }
    public static function REVENEXXCUSTOMERSCONTACTSMANAGE(): PrincipalResolutionPermissions
    {
        if (!isset(self::$REVENEXXCUSTOMERSCONTACTSMANAGE)) {
            self::$REVENEXXCUSTOMERSCONTACTSMANAGE = new PrincipalResolutionPermissions('revenexx.customers.contacts.manage');
        }
        return self::$REVENEXXCUSTOMERSCONTACTSMANAGE;
    }
    public static function REVENEXXCUSTOMERSORGANIZATIONSMANAGE(): PrincipalResolutionPermissions
    {
        if (!isset(self::$REVENEXXCUSTOMERSORGANIZATIONSMANAGE)) {
            self::$REVENEXXCUSTOMERSORGANIZATIONSMANAGE = new PrincipalResolutionPermissions('revenexx.customers.organizations.manage');
        }
        return self::$REVENEXXCUSTOMERSORGANIZATIONSMANAGE;
    }
}
