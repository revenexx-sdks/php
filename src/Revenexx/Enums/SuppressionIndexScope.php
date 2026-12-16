<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SuppressionIndexScope implements JsonSerializable
{
    private static SuppressionIndexScope $ALL;
    private static SuppressionIndexScope $MARKETING;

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

    public static function ALL(): SuppressionIndexScope
    {
        if (!isset(self::$ALL)) {
            self::$ALL = new SuppressionIndexScope('all');
        }
        return self::$ALL;
    }
    public static function MARKETING(): SuppressionIndexScope
    {
        if (!isset(self::$MARKETING)) {
            self::$MARKETING = new SuppressionIndexScope('marketing');
        }
        return self::$MARKETING;
    }
}
