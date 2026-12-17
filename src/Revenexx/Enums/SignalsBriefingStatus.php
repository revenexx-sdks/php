<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SignalsBriefingStatus implements JsonSerializable
{
    private static SignalsBriefingStatus $OFF;
    private static SignalsBriefingStatus $UNAVAILABLE;
    private static SignalsBriefingStatus $EMPTY;
    private static SignalsBriefingStatus $REFUSED;
    private static SignalsBriefingStatus $WRITTEN;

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

    public static function OFF(): SignalsBriefingStatus
    {
        if (!isset(self::$OFF)) {
            self::$OFF = new SignalsBriefingStatus('off');
        }
        return self::$OFF;
    }
    public static function UNAVAILABLE(): SignalsBriefingStatus
    {
        if (!isset(self::$UNAVAILABLE)) {
            self::$UNAVAILABLE = new SignalsBriefingStatus('unavailable');
        }
        return self::$UNAVAILABLE;
    }
    public static function EMPTY(): SignalsBriefingStatus
    {
        if (!isset(self::$EMPTY)) {
            self::$EMPTY = new SignalsBriefingStatus('empty');
        }
        return self::$EMPTY;
    }
    public static function REFUSED(): SignalsBriefingStatus
    {
        if (!isset(self::$REFUSED)) {
            self::$REFUSED = new SignalsBriefingStatus('refused');
        }
        return self::$REFUSED;
    }
    public static function WRITTEN(): SignalsBriefingStatus
    {
        if (!isset(self::$WRITTEN)) {
            self::$WRITTEN = new SignalsBriefingStatus('written');
        }
        return self::$WRITTEN;
    }
}
