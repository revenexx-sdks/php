<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpChecklistStatus implements JsonSerializable
{
    private static HelpChecklistStatus $DRAFT;
    private static HelpChecklistStatus $LIVE;
    private static HelpChecklistStatus $ARCHIVED;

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

    public static function DRAFT(): HelpChecklistStatus
    {
        if (!isset(self::$DRAFT)) {
            self::$DRAFT = new HelpChecklistStatus('draft');
        }
        return self::$DRAFT;
    }
    public static function LIVE(): HelpChecklistStatus
    {
        if (!isset(self::$LIVE)) {
            self::$LIVE = new HelpChecklistStatus('live');
        }
        return self::$LIVE;
    }
    public static function ARCHIVED(): HelpChecklistStatus
    {
        if (!isset(self::$ARCHIVED)) {
            self::$ARCHIVED = new HelpChecklistStatus('archived');
        }
        return self::$ARCHIVED;
    }
}
