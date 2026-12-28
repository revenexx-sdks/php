<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PlatformState implements JsonSerializable
{
    private static PlatformState $CONNECTED;
    private static PlatformState $CONNECTIONMISSING;
    private static PlatformState $CONSENTREQUIRED;
    private static PlatformState $RECONNECTREQUIRED;
    private static PlatformState $CONNECTIONNOTDECLARED;
    private static PlatformState $CONNECTUNAVAILABLE;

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

    public static function CONNECTED(): PlatformState
    {
        if (!isset(self::$CONNECTED)) {
            self::$CONNECTED = new PlatformState('connected');
        }
        return self::$CONNECTED;
    }
    public static function CONNECTIONMISSING(): PlatformState
    {
        if (!isset(self::$CONNECTIONMISSING)) {
            self::$CONNECTIONMISSING = new PlatformState('connection_missing');
        }
        return self::$CONNECTIONMISSING;
    }
    public static function CONSENTREQUIRED(): PlatformState
    {
        if (!isset(self::$CONSENTREQUIRED)) {
            self::$CONSENTREQUIRED = new PlatformState('consent_required');
        }
        return self::$CONSENTREQUIRED;
    }
    public static function RECONNECTREQUIRED(): PlatformState
    {
        if (!isset(self::$RECONNECTREQUIRED)) {
            self::$RECONNECTREQUIRED = new PlatformState('reconnect_required');
        }
        return self::$RECONNECTREQUIRED;
    }
    public static function CONNECTIONNOTDECLARED(): PlatformState
    {
        if (!isset(self::$CONNECTIONNOTDECLARED)) {
            self::$CONNECTIONNOTDECLARED = new PlatformState('connection_not_declared');
        }
        return self::$CONNECTIONNOTDECLARED;
    }
    public static function CONNECTUNAVAILABLE(): PlatformState
    {
        if (!isset(self::$CONNECTUNAVAILABLE)) {
            self::$CONNECTUNAVAILABLE = new PlatformState('connect_unavailable');
        }
        return self::$CONNECTUNAVAILABLE;
    }
}
