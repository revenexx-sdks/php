<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CustomersContactsListShopAccess implements JsonSerializable
{
    private static CustomersContactsListShopAccess $CANORDER;
    private static CustomersContactsListShopAccess $INVITED;
    private static CustomersContactsListShopAccess $PENDING;
    private static CustomersContactsListShopAccess $BLOCKED;
    private static CustomersContactsListShopAccess $NONE;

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

    public static function CANORDER(): CustomersContactsListShopAccess
    {
        if (!isset(self::$CANORDER)) {
            self::$CANORDER = new CustomersContactsListShopAccess('can_order');
        }
        return self::$CANORDER;
    }
    public static function INVITED(): CustomersContactsListShopAccess
    {
        if (!isset(self::$INVITED)) {
            self::$INVITED = new CustomersContactsListShopAccess('invited');
        }
        return self::$INVITED;
    }
    public static function PENDING(): CustomersContactsListShopAccess
    {
        if (!isset(self::$PENDING)) {
            self::$PENDING = new CustomersContactsListShopAccess('pending');
        }
        return self::$PENDING;
    }
    public static function BLOCKED(): CustomersContactsListShopAccess
    {
        if (!isset(self::$BLOCKED)) {
            self::$BLOCKED = new CustomersContactsListShopAccess('blocked');
        }
        return self::$BLOCKED;
    }
    public static function NONE(): CustomersContactsListShopAccess
    {
        if (!isset(self::$NONE)) {
            self::$NONE = new CustomersContactsListShopAccess('none');
        }
        return self::$NONE;
    }
}
