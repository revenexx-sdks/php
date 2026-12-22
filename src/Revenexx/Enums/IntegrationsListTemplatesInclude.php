<?php

namespace Revenexx\Enums;

use JsonSerializable;

class IntegrationsListTemplatesInclude implements JsonSerializable
{
    private static IntegrationsListTemplatesInclude $DEFINITION;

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

    public static function DEFINITION(): IntegrationsListTemplatesInclude
    {
        if (!isset(self::$DEFINITION)) {
            self::$DEFINITION = new IntegrationsListTemplatesInclude('definition');
        }
        return self::$DEFINITION;
    }
}
