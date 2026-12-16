<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ContactPermissionsPermissions implements JsonSerializable
{
    private static ContactPermissionsPermissions $REVENEXXPRICESREAD;
    private static ContactPermissionsPermissions $REVENEXXCARTSMANAGE;
    private static ContactPermissionsPermissions $REVENEXXORDERLISTSMANAGE;
    private static ContactPermissionsPermissions $REVENEXXORDERSCREATE;
    private static ContactPermissionsPermissions $REVENEXXORDERSREQUEST;
    private static ContactPermissionsPermissions $REVENEXXORDERSAPPROVE;
    private static ContactPermissionsPermissions $REVENEXXORDERSREAD;
    private static ContactPermissionsPermissions $REVENEXXCUSTOMERSADDRESSESMANAGE;
    private static ContactPermissionsPermissions $REVENEXXCUSTOMERSCONTACTSREAD;
    private static ContactPermissionsPermissions $REVENEXXCUSTOMERSCONTACTSMANAGE;
    private static ContactPermissionsPermissions $REVENEXXCUSTOMERSORGANIZATIONSMANAGE;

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

    public static function REVENEXXPRICESREAD(): ContactPermissionsPermissions
    {
        if (!isset(self::$REVENEXXPRICESREAD)) {
            self::$REVENEXXPRICESREAD = new ContactPermissionsPermissions('revenexx.prices.read');
        }
        return self::$REVENEXXPRICESREAD;
    }
    public static function REVENEXXCARTSMANAGE(): ContactPermissionsPermissions
    {
        if (!isset(self::$REVENEXXCARTSMANAGE)) {
            self::$REVENEXXCARTSMANAGE = new ContactPermissionsPermissions('revenexx.carts.manage');
        }
        return self::$REVENEXXCARTSMANAGE;
    }
    public static function REVENEXXORDERLISTSMANAGE(): ContactPermissionsPermissions
    {
        if (!isset(self::$REVENEXXORDERLISTSMANAGE)) {
            self::$REVENEXXORDERLISTSMANAGE = new ContactPermissionsPermissions('revenexx.orderlists.manage');
        }
        return self::$REVENEXXORDERLISTSMANAGE;
    }
    public static function REVENEXXORDERSCREATE(): ContactPermissionsPermissions
    {
        if (!isset(self::$REVENEXXORDERSCREATE)) {
            self::$REVENEXXORDERSCREATE = new ContactPermissionsPermissions('revenexx.orders.create');
        }
        return self::$REVENEXXORDERSCREATE;
    }
    public static function REVENEXXORDERSREQUEST(): ContactPermissionsPermissions
    {
        if (!isset(self::$REVENEXXORDERSREQUEST)) {
            self::$REVENEXXORDERSREQUEST = new ContactPermissionsPermissions('revenexx.orders.request');
        }
        return self::$REVENEXXORDERSREQUEST;
    }
    public static function REVENEXXORDERSAPPROVE(): ContactPermissionsPermissions
    {
        if (!isset(self::$REVENEXXORDERSAPPROVE)) {
            self::$REVENEXXORDERSAPPROVE = new ContactPermissionsPermissions('revenexx.orders.approve');
        }
        return self::$REVENEXXORDERSAPPROVE;
    }
    public static function REVENEXXORDERSREAD(): ContactPermissionsPermissions
    {
        if (!isset(self::$REVENEXXORDERSREAD)) {
            self::$REVENEXXORDERSREAD = new ContactPermissionsPermissions('revenexx.orders.read');
        }
        return self::$REVENEXXORDERSREAD;
    }
    public static function REVENEXXCUSTOMERSADDRESSESMANAGE(): ContactPermissionsPermissions
    {
        if (!isset(self::$REVENEXXCUSTOMERSADDRESSESMANAGE)) {
            self::$REVENEXXCUSTOMERSADDRESSESMANAGE = new ContactPermissionsPermissions('revenexx.customers.addresses.manage');
        }
        return self::$REVENEXXCUSTOMERSADDRESSESMANAGE;
    }
    public static function REVENEXXCUSTOMERSCONTACTSREAD(): ContactPermissionsPermissions
    {
        if (!isset(self::$REVENEXXCUSTOMERSCONTACTSREAD)) {
            self::$REVENEXXCUSTOMERSCONTACTSREAD = new ContactPermissionsPermissions('revenexx.customers.contacts.read');
        }
        return self::$REVENEXXCUSTOMERSCONTACTSREAD;
    }
    public static function REVENEXXCUSTOMERSCONTACTSMANAGE(): ContactPermissionsPermissions
    {
        if (!isset(self::$REVENEXXCUSTOMERSCONTACTSMANAGE)) {
            self::$REVENEXXCUSTOMERSCONTACTSMANAGE = new ContactPermissionsPermissions('revenexx.customers.contacts.manage');
        }
        return self::$REVENEXXCUSTOMERSCONTACTSMANAGE;
    }
    public static function REVENEXXCUSTOMERSORGANIZATIONSMANAGE(): ContactPermissionsPermissions
    {
        if (!isset(self::$REVENEXXCUSTOMERSORGANIZATIONSMANAGE)) {
            self::$REVENEXXCUSTOMERSORGANIZATIONSMANAGE = new ContactPermissionsPermissions('revenexx.customers.organizations.manage');
        }
        return self::$REVENEXXCUSTOMERSORGANIZATIONSMANAGE;
    }
}
