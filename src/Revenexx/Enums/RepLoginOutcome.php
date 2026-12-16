<?php

namespace Revenexx\Enums;

use JsonSerializable;

class RepLoginOutcome implements JsonSerializable
{
    private static RepLoginOutcome $CREATED;
    private static RepLoginOutcome $LINKED;
    private static RepLoginOutcome $KEPT;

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

    public static function CREATED(): RepLoginOutcome
    {
        if (!isset(self::$CREATED)) {
            self::$CREATED = new RepLoginOutcome('created');
        }
        return self::$CREATED;
    }
    public static function LINKED(): RepLoginOutcome
    {
        if (!isset(self::$LINKED)) {
            self::$LINKED = new RepLoginOutcome('linked');
        }
        return self::$LINKED;
    }
    public static function KEPT(): RepLoginOutcome
    {
        if (!isset(self::$KEPT)) {
            self::$KEPT = new RepLoginOutcome('kept');
        }
        return self::$KEPT;
    }
}
