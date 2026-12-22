<?php

namespace Revenexx\Enums;

use JsonSerializable;

class IntegrationsDirection implements JsonSerializable
{
    private static IntegrationsDirection $ASC;
    private static IntegrationsDirection $DESC;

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

    public static function ASC(): IntegrationsDirection
    {
        if (!isset(self::$ASC)) {
            self::$ASC = new IntegrationsDirection('asc');
        }
        return self::$ASC;
    }
    public static function DESC(): IntegrationsDirection
    {
        if (!isset(self::$DESC)) {
            self::$DESC = new IntegrationsDirection('desc');
        }
        return self::$DESC;
    }
}
