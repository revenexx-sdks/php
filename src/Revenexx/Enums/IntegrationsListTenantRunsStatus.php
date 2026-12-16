<?php

namespace Revenexx\Enums;

use JsonSerializable;

class IntegrationsListTenantRunsStatus implements JsonSerializable
{
    private static IntegrationsListTenantRunsStatus $PENDING;
    private static IntegrationsListTenantRunsStatus $RUNNING;
    private static IntegrationsListTenantRunsStatus $COMPLETED;
    private static IntegrationsListTenantRunsStatus $FAILED;
    private static IntegrationsListTenantRunsStatus $CANCELLED;
    private static IntegrationsListTenantRunsStatus $TERMINATED;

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

    public static function PENDING(): IntegrationsListTenantRunsStatus
    {
        if (!isset(self::$PENDING)) {
            self::$PENDING = new IntegrationsListTenantRunsStatus('pending');
        }
        return self::$PENDING;
    }
    public static function RUNNING(): IntegrationsListTenantRunsStatus
    {
        if (!isset(self::$RUNNING)) {
            self::$RUNNING = new IntegrationsListTenantRunsStatus('running');
        }
        return self::$RUNNING;
    }
    public static function COMPLETED(): IntegrationsListTenantRunsStatus
    {
        if (!isset(self::$COMPLETED)) {
            self::$COMPLETED = new IntegrationsListTenantRunsStatus('completed');
        }
        return self::$COMPLETED;
    }
    public static function FAILED(): IntegrationsListTenantRunsStatus
    {
        if (!isset(self::$FAILED)) {
            self::$FAILED = new IntegrationsListTenantRunsStatus('failed');
        }
        return self::$FAILED;
    }
    public static function CANCELLED(): IntegrationsListTenantRunsStatus
    {
        if (!isset(self::$CANCELLED)) {
            self::$CANCELLED = new IntegrationsListTenantRunsStatus('cancelled');
        }
        return self::$CANCELLED;
    }
    public static function TERMINATED(): IntegrationsListTenantRunsStatus
    {
        if (!isset(self::$TERMINATED)) {
            self::$TERMINATED = new IntegrationsListTenantRunsStatus('terminated');
        }
        return self::$TERMINATED;
    }
}
