<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpAnchorsListState implements JsonSerializable
{
    private static HelpAnchorsListState $UNKNOWN;
    private static HelpAnchorsListState $FOUND;
    private static HelpAnchorsListState $MISSING;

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

    public static function UNKNOWN(): HelpAnchorsListState
    {
        if (!isset(self::$UNKNOWN)) {
            self::$UNKNOWN = new HelpAnchorsListState('unknown');
        }
        return self::$UNKNOWN;
    }
    public static function FOUND(): HelpAnchorsListState
    {
        if (!isset(self::$FOUND)) {
            self::$FOUND = new HelpAnchorsListState('found');
        }
        return self::$FOUND;
    }
    public static function MISSING(): HelpAnchorsListState
    {
        if (!isset(self::$MISSING)) {
            self::$MISSING = new HelpAnchorsListState('missing');
        }
        return self::$MISSING;
    }
}
