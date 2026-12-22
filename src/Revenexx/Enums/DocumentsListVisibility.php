<?php

namespace Revenexx\Enums;

use JsonSerializable;

class DocumentsListVisibility implements JsonSerializable
{
    private static DocumentsListVisibility $INTERNAL;
    private static DocumentsListVisibility $CUSTOMER;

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

    public static function INTERNAL(): DocumentsListVisibility
    {
        if (!isset(self::$INTERNAL)) {
            self::$INTERNAL = new DocumentsListVisibility('internal');
        }
        return self::$INTERNAL;
    }
    public static function CUSTOMER(): DocumentsListVisibility
    {
        if (!isset(self::$CUSTOMER)) {
            self::$CUSTOMER = new DocumentsListVisibility('customer');
        }
        return self::$CUSTOMER;
    }
}
