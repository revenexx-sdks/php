<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpProgressState implements JsonSerializable
{
    private static HelpProgressState $STARTED;
    private static HelpProgressState $COMPLETED;
    private static HelpProgressState $ABANDONED;
    private static HelpProgressState $DISMISSED;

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

    public static function STARTED(): HelpProgressState
    {
        if (!isset(self::$STARTED)) {
            self::$STARTED = new HelpProgressState('started');
        }
        return self::$STARTED;
    }
    public static function COMPLETED(): HelpProgressState
    {
        if (!isset(self::$COMPLETED)) {
            self::$COMPLETED = new HelpProgressState('completed');
        }
        return self::$COMPLETED;
    }
    public static function ABANDONED(): HelpProgressState
    {
        if (!isset(self::$ABANDONED)) {
            self::$ABANDONED = new HelpProgressState('abandoned');
        }
        return self::$ABANDONED;
    }
    public static function DISMISSED(): HelpProgressState
    {
        if (!isset(self::$DISMISSED)) {
            self::$DISMISSED = new HelpProgressState('dismissed');
        }
        return self::$DISMISSED;
    }
}
