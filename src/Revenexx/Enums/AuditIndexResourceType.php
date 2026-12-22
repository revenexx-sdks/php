<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AuditIndexResourceType implements JsonSerializable
{
    private static AuditIndexResourceType $TEMPLATE;
    private static AuditIndexResourceType $LAYOUT;
    private static AuditIndexResourceType $SUPPRESSION;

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

    public static function TEMPLATE(): AuditIndexResourceType
    {
        if (!isset(self::$TEMPLATE)) {
            self::$TEMPLATE = new AuditIndexResourceType('template');
        }
        return self::$TEMPLATE;
    }
    public static function LAYOUT(): AuditIndexResourceType
    {
        if (!isset(self::$LAYOUT)) {
            self::$LAYOUT = new AuditIndexResourceType('layout');
        }
        return self::$LAYOUT;
    }
    public static function SUPPRESSION(): AuditIndexResourceType
    {
        if (!isset(self::$SUPPRESSION)) {
            self::$SUPPRESSION = new AuditIndexResourceType('suppression');
        }
        return self::$SUPPRESSION;
    }
}
