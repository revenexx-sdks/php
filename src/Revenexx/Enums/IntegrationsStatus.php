<?php

namespace Revenexx\Enums;

use JsonSerializable;

class IntegrationsStatus implements JsonSerializable
{
    private static IntegrationsStatus $PENDING;
    private static IntegrationsStatus $RUNNING;
    private static IntegrationsStatus $COMPLETED;
    private static IntegrationsStatus $FAILED;
    private static IntegrationsStatus $CANCELLED;
    private static IntegrationsStatus $TERMINATED;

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

    public static function PENDING(): IntegrationsStatus
    {
        if (!isset(self::$PENDING)) {
            self::$PENDING = new IntegrationsStatus('pending');
        }
        return self::$PENDING;
    }
    public static function RUNNING(): IntegrationsStatus
    {
        if (!isset(self::$RUNNING)) {
            self::$RUNNING = new IntegrationsStatus('running');
        }
        return self::$RUNNING;
    }
    public static function COMPLETED(): IntegrationsStatus
    {
        if (!isset(self::$COMPLETED)) {
            self::$COMPLETED = new IntegrationsStatus('completed');
        }
        return self::$COMPLETED;
    }
    public static function FAILED(): IntegrationsStatus
    {
        if (!isset(self::$FAILED)) {
            self::$FAILED = new IntegrationsStatus('failed');
        }
        return self::$FAILED;
    }
    public static function CANCELLED(): IntegrationsStatus
    {
        if (!isset(self::$CANCELLED)) {
            self::$CANCELLED = new IntegrationsStatus('cancelled');
        }
        return self::$CANCELLED;
    }
    public static function TERMINATED(): IntegrationsStatus
    {
        if (!isset(self::$TERMINATED)) {
            self::$TERMINATED = new IntegrationsStatus('terminated');
        }
        return self::$TERMINATED;
    }
}
