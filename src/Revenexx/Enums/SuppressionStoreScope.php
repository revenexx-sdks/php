<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SuppressionStoreScope implements JsonSerializable
{
    private static SuppressionStoreScope $ALL;
    private static SuppressionStoreScope $MARKETING;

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

    public static function ALL(): SuppressionStoreScope
    {
        if (!isset(self::$ALL)) {
            self::$ALL = new SuppressionStoreScope('all');
        }
        return self::$ALL;
    }
    public static function MARKETING(): SuppressionStoreScope
    {
        if (!isset(self::$MARKETING)) {
            self::$MARKETING = new SuppressionStoreScope('marketing');
        }
        return self::$MARKETING;
    }
}
