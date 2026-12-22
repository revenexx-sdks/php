<?php

namespace Revenexx\Enums;

use JsonSerializable;

class IntegrationsSort implements JsonSerializable
{
    private static IntegrationsSort $CREATEDAT;
    private static IntegrationsSort $STARTEDAT;
    private static IntegrationsSort $DURATION;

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

    public static function CREATEDAT(): IntegrationsSort
    {
        if (!isset(self::$CREATEDAT)) {
            self::$CREATEDAT = new IntegrationsSort('created_at');
        }
        return self::$CREATEDAT;
    }
    public static function STARTEDAT(): IntegrationsSort
    {
        if (!isset(self::$STARTEDAT)) {
            self::$STARTEDAT = new IntegrationsSort('started_at');
        }
        return self::$STARTEDAT;
    }
    public static function DURATION(): IntegrationsSort
    {
        if (!isset(self::$DURATION)) {
            self::$DURATION = new IntegrationsSort('duration');
        }
        return self::$DURATION;
    }
}
