<?php

namespace Revenexx\Enums;

use JsonSerializable;

class IntegrationsCreateWorkflowExecutionMode implements JsonSerializable
{
    private static IntegrationsCreateWorkflowExecutionMode $ASYNCONLY;
    private static IntegrationsCreateWorkflowExecutionMode $SYNCONLY;
    private static IntegrationsCreateWorkflowExecutionMode $CALLERDECIDES;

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

    public static function ASYNCONLY(): IntegrationsCreateWorkflowExecutionMode
    {
        if (!isset(self::$ASYNCONLY)) {
            self::$ASYNCONLY = new IntegrationsCreateWorkflowExecutionMode('async_only');
        }
        return self::$ASYNCONLY;
    }
    public static function SYNCONLY(): IntegrationsCreateWorkflowExecutionMode
    {
        if (!isset(self::$SYNCONLY)) {
            self::$SYNCONLY = new IntegrationsCreateWorkflowExecutionMode('sync_only');
        }
        return self::$SYNCONLY;
    }
    public static function CALLERDECIDES(): IntegrationsCreateWorkflowExecutionMode
    {
        if (!isset(self::$CALLERDECIDES)) {
            self::$CALLERDECIDES = new IntegrationsCreateWorkflowExecutionMode('caller_decides');
        }
        return self::$CALLERDECIDES;
    }
}
