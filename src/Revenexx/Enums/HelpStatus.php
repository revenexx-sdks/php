<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpStatus implements JsonSerializable
{
    private static HelpStatus $DRAFT;
    private static HelpStatus $LIVE;
    private static HelpStatus $ARCHIVED;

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

    public static function DRAFT(): HelpStatus
    {
        if (!isset(self::$DRAFT)) {
            self::$DRAFT = new HelpStatus('draft');
        }
        return self::$DRAFT;
    }
    public static function LIVE(): HelpStatus
    {
        if (!isset(self::$LIVE)) {
            self::$LIVE = new HelpStatus('live');
        }
        return self::$LIVE;
    }
    public static function ARCHIVED(): HelpStatus
    {
        if (!isset(self::$ARCHIVED)) {
            self::$ARCHIVED = new HelpStatus('archived');
        }
        return self::$ARCHIVED;
    }
}
