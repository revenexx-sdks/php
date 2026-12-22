<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CustomersAddressesListValidationStatus implements JsonSerializable
{
    private static CustomersAddressesListValidationStatus $UNCHECKED;
    private static CustomersAddressesListValidationStatus $VALID;
    private static CustomersAddressesListValidationStatus $CORRECTED;
    private static CustomersAddressesListValidationStatus $SUSPECT;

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

    public static function UNCHECKED(): CustomersAddressesListValidationStatus
    {
        if (!isset(self::$UNCHECKED)) {
            self::$UNCHECKED = new CustomersAddressesListValidationStatus('unchecked');
        }
        return self::$UNCHECKED;
    }
    public static function VALID(): CustomersAddressesListValidationStatus
    {
        if (!isset(self::$VALID)) {
            self::$VALID = new CustomersAddressesListValidationStatus('valid');
        }
        return self::$VALID;
    }
    public static function CORRECTED(): CustomersAddressesListValidationStatus
    {
        if (!isset(self::$CORRECTED)) {
            self::$CORRECTED = new CustomersAddressesListValidationStatus('corrected');
        }
        return self::$CORRECTED;
    }
    public static function SUSPECT(): CustomersAddressesListValidationStatus
    {
        if (!isset(self::$SUSPECT)) {
            self::$SUSPECT = new CustomersAddressesListValidationStatus('suspect');
        }
        return self::$SUSPECT;
    }
}
