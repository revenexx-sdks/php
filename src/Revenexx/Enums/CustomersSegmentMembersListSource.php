<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CustomersSegmentMembersListSource implements JsonSerializable
{
    private static CustomersSegmentMembersListSource $MANUAL;
    private static CustomersSegmentMembersListSource $RULE;
    private static CustomersSegmentMembersListSource $SYNC;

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

    public static function MANUAL(): CustomersSegmentMembersListSource
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new CustomersSegmentMembersListSource('manual');
        }
        return self::$MANUAL;
    }
    public static function RULE(): CustomersSegmentMembersListSource
    {
        if (!isset(self::$RULE)) {
            self::$RULE = new CustomersSegmentMembersListSource('rule');
        }
        return self::$RULE;
    }
    public static function SYNC(): CustomersSegmentMembersListSource
    {
        if (!isset(self::$SYNC)) {
            self::$SYNC = new CustomersSegmentMembersListSource('sync');
        }
        return self::$SYNC;
    }
}
