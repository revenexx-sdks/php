<?php

namespace Revenexx\Enums;

use JsonSerializable;

class IntegrationsUpdateWorkflowExecutionMode implements JsonSerializable
{
    private static IntegrationsUpdateWorkflowExecutionMode $ASYNCONLY;
    private static IntegrationsUpdateWorkflowExecutionMode $SYNCONLY;
    private static IntegrationsUpdateWorkflowExecutionMode $CALLERDECIDES;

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

    public static function ASYNCONLY(): IntegrationsUpdateWorkflowExecutionMode
    {
        if (!isset(self::$ASYNCONLY)) {
            self::$ASYNCONLY = new IntegrationsUpdateWorkflowExecutionMode('async_only');
        }
        return self::$ASYNCONLY;
    }
    public static function SYNCONLY(): IntegrationsUpdateWorkflowExecutionMode
    {
        if (!isset(self::$SYNCONLY)) {
            self::$SYNCONLY = new IntegrationsUpdateWorkflowExecutionMode('sync_only');
        }
        return self::$SYNCONLY;
    }
    public static function CALLERDECIDES(): IntegrationsUpdateWorkflowExecutionMode
    {
        if (!isset(self::$CALLERDECIDES)) {
            self::$CALLERDECIDES = new IntegrationsUpdateWorkflowExecutionMode('caller_decides');
        }
        return self::$CALLERDECIDES;
    }
}
