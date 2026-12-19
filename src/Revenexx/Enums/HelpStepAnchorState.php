<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpStepAnchorState implements JsonSerializable
{
    private static HelpStepAnchorState $UNKNOWN;
    private static HelpStepAnchorState $FOUND;
    private static HelpStepAnchorState $MISSING;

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

    public static function UNKNOWN(): HelpStepAnchorState
    {
        if (!isset(self::$UNKNOWN)) {
            self::$UNKNOWN = new HelpStepAnchorState('unknown');
        }
        return self::$UNKNOWN;
    }
    public static function FOUND(): HelpStepAnchorState
    {
        if (!isset(self::$FOUND)) {
            self::$FOUND = new HelpStepAnchorState('found');
        }
        return self::$FOUND;
    }
    public static function MISSING(): HelpStepAnchorState
    {
        if (!isset(self::$MISSING)) {
            self::$MISSING = new HelpStepAnchorState('missing');
        }
        return self::$MISSING;
    }
}
