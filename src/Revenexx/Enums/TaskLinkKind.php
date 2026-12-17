<?php

namespace Revenexx\Enums;

use JsonSerializable;

class TaskLinkKind implements JsonSerializable
{
    private static TaskLinkKind $VISIT;
    private static TaskLinkKind $QUOTE;
    private static TaskLinkKind $ORDER;
    private static TaskLinkKind $LEAD;
    private static TaskLinkKind $OPPORTUNITY;
    private static TaskLinkKind $ACTIVITY;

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

    public static function VISIT(): TaskLinkKind
    {
        if (!isset(self::$VISIT)) {
            self::$VISIT = new TaskLinkKind('visit');
        }
        return self::$VISIT;
    }
    public static function QUOTE(): TaskLinkKind
    {
        if (!isset(self::$QUOTE)) {
            self::$QUOTE = new TaskLinkKind('quote');
        }
        return self::$QUOTE;
    }
    public static function ORDER(): TaskLinkKind
    {
        if (!isset(self::$ORDER)) {
            self::$ORDER = new TaskLinkKind('order');
        }
        return self::$ORDER;
    }
    public static function LEAD(): TaskLinkKind
    {
        if (!isset(self::$LEAD)) {
            self::$LEAD = new TaskLinkKind('lead');
        }
        return self::$LEAD;
    }
    public static function OPPORTUNITY(): TaskLinkKind
    {
        if (!isset(self::$OPPORTUNITY)) {
            self::$OPPORTUNITY = new TaskLinkKind('opportunity');
        }
        return self::$OPPORTUNITY;
    }
    public static function ACTIVITY(): TaskLinkKind
    {
        if (!isset(self::$ACTIVITY)) {
            self::$ACTIVITY = new TaskLinkKind('activity');
        }
        return self::$ACTIVITY;
    }
}
