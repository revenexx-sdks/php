<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpAnchorState implements JsonSerializable
{
    private static HelpAnchorState $UNKNOWN;
    private static HelpAnchorState $FOUND;
    private static HelpAnchorState $MISSING;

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

    public static function UNKNOWN(): HelpAnchorState
    {
        if (!isset(self::$UNKNOWN)) {
            self::$UNKNOWN = new HelpAnchorState('unknown');
        }
        return self::$UNKNOWN;
    }
    public static function FOUND(): HelpAnchorState
    {
        if (!isset(self::$FOUND)) {
            self::$FOUND = new HelpAnchorState('found');
        }
        return self::$FOUND;
    }
    public static function MISSING(): HelpAnchorState
    {
        if (!isset(self::$MISSING)) {
            self::$MISSING = new HelpAnchorState('missing');
        }
        return self::$MISSING;
    }
}
