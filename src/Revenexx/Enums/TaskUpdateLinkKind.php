<?php

namespace Revenexx\Enums;

use JsonSerializable;

class TaskUpdateLinkKind implements JsonSerializable
{
    private static TaskUpdateLinkKind $VISIT;
    private static TaskUpdateLinkKind $QUOTE;
    private static TaskUpdateLinkKind $ORDER;
    private static TaskUpdateLinkKind $LEAD;
    private static TaskUpdateLinkKind $OPPORTUNITY;
    private static TaskUpdateLinkKind $ACTIVITY;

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

    public static function VISIT(): TaskUpdateLinkKind
    {
        if (!isset(self::$VISIT)) {
            self::$VISIT = new TaskUpdateLinkKind('visit');
        }
        return self::$VISIT;
    }
    public static function QUOTE(): TaskUpdateLinkKind
    {
        if (!isset(self::$QUOTE)) {
            self::$QUOTE = new TaskUpdateLinkKind('quote');
        }
        return self::$QUOTE;
    }
    public static function ORDER(): TaskUpdateLinkKind
    {
        if (!isset(self::$ORDER)) {
            self::$ORDER = new TaskUpdateLinkKind('order');
        }
        return self::$ORDER;
    }
    public static function LEAD(): TaskUpdateLinkKind
    {
        if (!isset(self::$LEAD)) {
            self::$LEAD = new TaskUpdateLinkKind('lead');
        }
        return self::$LEAD;
    }
    public static function OPPORTUNITY(): TaskUpdateLinkKind
    {
        if (!isset(self::$OPPORTUNITY)) {
            self::$OPPORTUNITY = new TaskUpdateLinkKind('opportunity');
        }
        return self::$OPPORTUNITY;
    }
    public static function ACTIVITY(): TaskUpdateLinkKind
    {
        if (!isset(self::$ACTIVITY)) {
            self::$ACTIVITY = new TaskUpdateLinkKind('activity');
        }
        return self::$ACTIVITY;
    }
}
