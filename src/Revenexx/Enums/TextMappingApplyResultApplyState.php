<?php

namespace Revenexx\Enums;

use JsonSerializable;

class TextMappingApplyResultApplyState implements JsonSerializable
{
    private static TextMappingApplyResultApplyState $PENDING;
    private static TextMappingApplyResultApplyState $RUNNING;
    private static TextMappingApplyResultApplyState $DONE;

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

    public static function PENDING(): TextMappingApplyResultApplyState
    {
        if (!isset(self::$PENDING)) {
            self::$PENDING = new TextMappingApplyResultApplyState('pending');
        }
        return self::$PENDING;
    }
    public static function RUNNING(): TextMappingApplyResultApplyState
    {
        if (!isset(self::$RUNNING)) {
            self::$RUNNING = new TextMappingApplyResultApplyState('running');
        }
        return self::$RUNNING;
    }
    public static function DONE(): TextMappingApplyResultApplyState
    {
        if (!isset(self::$DONE)) {
            self::$DONE = new TextMappingApplyResultApplyState('done');
        }
        return self::$DONE;
    }
}
