<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CustomersSegmentsListMemberType implements JsonSerializable
{
    private static CustomersSegmentsListMemberType $ORGANIZATION;
    private static CustomersSegmentsListMemberType $CONTACT;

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

    public static function ORGANIZATION(): CustomersSegmentsListMemberType
    {
        if (!isset(self::$ORGANIZATION)) {
            self::$ORGANIZATION = new CustomersSegmentsListMemberType('organization');
        }
        return self::$ORGANIZATION;
    }
    public static function CONTACT(): CustomersSegmentsListMemberType
    {
        if (!isset(self::$CONTACT)) {
            self::$CONTACT = new CustomersSegmentsListMemberType('contact');
        }
        return self::$CONTACT;
    }
}
