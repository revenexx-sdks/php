<?php

namespace Revenexx\Enums;

use JsonSerializable;

class RepLoginRemovalState implements JsonSerializable
{
    private static RepLoginRemovalState $DELETED;
    private static RepLoginRemovalState $SHARED;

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

    public static function DELETED(): RepLoginRemovalState
    {
        if (!isset(self::$DELETED)) {
            self::$DELETED = new RepLoginRemovalState('deleted');
        }
        return self::$DELETED;
    }
    public static function SHARED(): RepLoginRemovalState
    {
        if (!isset(self::$SHARED)) {
            self::$SHARED = new RepLoginRemovalState('shared');
        }
        return self::$SHARED;
    }
}
