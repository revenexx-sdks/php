<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsTasksCreateLinkKind implements JsonSerializable
{
    private static VisitsTasksCreateLinkKind $VISIT;
    private static VisitsTasksCreateLinkKind $QUOTE;
    private static VisitsTasksCreateLinkKind $ORDER;
    private static VisitsTasksCreateLinkKind $LEAD;
    private static VisitsTasksCreateLinkKind $OPPORTUNITY;
    private static VisitsTasksCreateLinkKind $ACTIVITY;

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

    public static function VISIT(): VisitsTasksCreateLinkKind
    {
        if (!isset(self::$VISIT)) {
            self::$VISIT = new VisitsTasksCreateLinkKind('visit');
        }
        return self::$VISIT;
    }
    public static function QUOTE(): VisitsTasksCreateLinkKind
    {
        if (!isset(self::$QUOTE)) {
            self::$QUOTE = new VisitsTasksCreateLinkKind('quote');
        }
        return self::$QUOTE;
    }
    public static function ORDER(): VisitsTasksCreateLinkKind
    {
        if (!isset(self::$ORDER)) {
            self::$ORDER = new VisitsTasksCreateLinkKind('order');
        }
        return self::$ORDER;
    }
    public static function LEAD(): VisitsTasksCreateLinkKind
    {
        if (!isset(self::$LEAD)) {
            self::$LEAD = new VisitsTasksCreateLinkKind('lead');
        }
        return self::$LEAD;
    }
    public static function OPPORTUNITY(): VisitsTasksCreateLinkKind
    {
        if (!isset(self::$OPPORTUNITY)) {
            self::$OPPORTUNITY = new VisitsTasksCreateLinkKind('opportunity');
        }
        return self::$OPPORTUNITY;
    }
    public static function ACTIVITY(): VisitsTasksCreateLinkKind
    {
        if (!isset(self::$ACTIVITY)) {
            self::$ACTIVITY = new VisitsTasksCreateLinkKind('activity');
        }
        return self::$ACTIVITY;
    }
}
