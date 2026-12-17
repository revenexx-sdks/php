<?php

namespace Revenexx\Enums;

use JsonSerializable;

class TaskCreateLinkKind implements JsonSerializable
{
    private static TaskCreateLinkKind $VISIT;
    private static TaskCreateLinkKind $QUOTE;
    private static TaskCreateLinkKind $ORDER;
    private static TaskCreateLinkKind $LEAD;
    private static TaskCreateLinkKind $OPPORTUNITY;
    private static TaskCreateLinkKind $ACTIVITY;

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

    public static function VISIT(): TaskCreateLinkKind
    {
        if (!isset(self::$VISIT)) {
            self::$VISIT = new TaskCreateLinkKind('visit');
        }
        return self::$VISIT;
    }
    public static function QUOTE(): TaskCreateLinkKind
    {
        if (!isset(self::$QUOTE)) {
            self::$QUOTE = new TaskCreateLinkKind('quote');
        }
        return self::$QUOTE;
    }
    public static function ORDER(): TaskCreateLinkKind
    {
        if (!isset(self::$ORDER)) {
            self::$ORDER = new TaskCreateLinkKind('order');
        }
        return self::$ORDER;
    }
    public static function LEAD(): TaskCreateLinkKind
    {
        if (!isset(self::$LEAD)) {
            self::$LEAD = new TaskCreateLinkKind('lead');
        }
        return self::$LEAD;
    }
    public static function OPPORTUNITY(): TaskCreateLinkKind
    {
        if (!isset(self::$OPPORTUNITY)) {
            self::$OPPORTUNITY = new TaskCreateLinkKind('opportunity');
        }
        return self::$OPPORTUNITY;
    }
    public static function ACTIVITY(): TaskCreateLinkKind
    {
        if (!isset(self::$ACTIVITY)) {
            self::$ACTIVITY = new TaskCreateLinkKind('activity');
        }
        return self::$ACTIVITY;
    }
}
