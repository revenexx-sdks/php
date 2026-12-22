<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CustomersAddressesListDeliveryPointType implements JsonSerializable
{
    private static CustomersAddressesListDeliveryPointType $STREET;
    private static CustomersAddressesListDeliveryPointType $PACKSTATION;
    private static CustomersAddressesListDeliveryPointType $POSTOFFICE;
    private static CustomersAddressesListDeliveryPointType $POBOX;
    private static CustomersAddressesListDeliveryPointType $MILITARY;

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

    public static function STREET(): CustomersAddressesListDeliveryPointType
    {
        if (!isset(self::$STREET)) {
            self::$STREET = new CustomersAddressesListDeliveryPointType('street');
        }
        return self::$STREET;
    }
    public static function PACKSTATION(): CustomersAddressesListDeliveryPointType
    {
        if (!isset(self::$PACKSTATION)) {
            self::$PACKSTATION = new CustomersAddressesListDeliveryPointType('packstation');
        }
        return self::$PACKSTATION;
    }
    public static function POSTOFFICE(): CustomersAddressesListDeliveryPointType
    {
        if (!isset(self::$POSTOFFICE)) {
            self::$POSTOFFICE = new CustomersAddressesListDeliveryPointType('post_office');
        }
        return self::$POSTOFFICE;
    }
    public static function POBOX(): CustomersAddressesListDeliveryPointType
    {
        if (!isset(self::$POBOX)) {
            self::$POBOX = new CustomersAddressesListDeliveryPointType('po_box');
        }
        return self::$POBOX;
    }
    public static function MILITARY(): CustomersAddressesListDeliveryPointType
    {
        if (!isset(self::$MILITARY)) {
            self::$MILITARY = new CustomersAddressesListDeliveryPointType('military');
        }
        return self::$MILITARY;
    }
}
