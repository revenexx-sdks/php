<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpMyProgressState implements JsonSerializable
{
    private static HelpMyProgressState $STARTED;
    private static HelpMyProgressState $COMPLETED;
    private static HelpMyProgressState $ABANDONED;
    private static HelpMyProgressState $DISMISSED;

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

    public static function STARTED(): HelpMyProgressState
    {
        if (!isset(self::$STARTED)) {
            self::$STARTED = new HelpMyProgressState('started');
        }
        return self::$STARTED;
    }
    public static function COMPLETED(): HelpMyProgressState
    {
        if (!isset(self::$COMPLETED)) {
            self::$COMPLETED = new HelpMyProgressState('completed');
        }
        return self::$COMPLETED;
    }
    public static function ABANDONED(): HelpMyProgressState
    {
        if (!isset(self::$ABANDONED)) {
            self::$ABANDONED = new HelpMyProgressState('abandoned');
        }
        return self::$ABANDONED;
    }
    public static function DISMISSED(): HelpMyProgressState
    {
        if (!isset(self::$DISMISSED)) {
            self::$DISMISSED = new HelpMyProgressState('dismissed');
        }
        return self::$DISMISSED;
    }
}
