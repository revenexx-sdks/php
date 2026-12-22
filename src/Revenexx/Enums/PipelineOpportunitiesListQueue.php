<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PipelineOpportunitiesListQueue implements JsonSerializable
{
    private static PipelineOpportunitiesListQueue $OPEN;
    private static PipelineOpportunitiesListQueue $CLOSINGTHISMONTH;
    private static PipelineOpportunitiesListQueue $OVERDUE;
    private static PipelineOpportunitiesListQueue $STUCK;
    private static PipelineOpportunitiesListQueue $NEEDSATTENTION;
    private static PipelineOpportunitiesListQueue $UNASSIGNED;
    private static PipelineOpportunitiesListQueue $OWNERINACTIVE;
    private static PipelineOpportunitiesListQueue $WON;
    private static PipelineOpportunitiesListQueue $LOST;
    private static PipelineOpportunitiesListQueue $TRASH;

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

    public static function OPEN(): PipelineOpportunitiesListQueue
    {
        if (!isset(self::$OPEN)) {
            self::$OPEN = new PipelineOpportunitiesListQueue('open');
        }
        return self::$OPEN;
    }
    public static function CLOSINGTHISMONTH(): PipelineOpportunitiesListQueue
    {
        if (!isset(self::$CLOSINGTHISMONTH)) {
            self::$CLOSINGTHISMONTH = new PipelineOpportunitiesListQueue('closing_this_month');
        }
        return self::$CLOSINGTHISMONTH;
    }
    public static function OVERDUE(): PipelineOpportunitiesListQueue
    {
        if (!isset(self::$OVERDUE)) {
            self::$OVERDUE = new PipelineOpportunitiesListQueue('overdue');
        }
        return self::$OVERDUE;
    }
    public static function STUCK(): PipelineOpportunitiesListQueue
    {
        if (!isset(self::$STUCK)) {
            self::$STUCK = new PipelineOpportunitiesListQueue('stuck');
        }
        return self::$STUCK;
    }
    public static function NEEDSATTENTION(): PipelineOpportunitiesListQueue
    {
        if (!isset(self::$NEEDSATTENTION)) {
            self::$NEEDSATTENTION = new PipelineOpportunitiesListQueue('needs_attention');
        }
        return self::$NEEDSATTENTION;
    }
    public static function UNASSIGNED(): PipelineOpportunitiesListQueue
    {
        if (!isset(self::$UNASSIGNED)) {
            self::$UNASSIGNED = new PipelineOpportunitiesListQueue('unassigned');
        }
        return self::$UNASSIGNED;
    }
    public static function OWNERINACTIVE(): PipelineOpportunitiesListQueue
    {
        if (!isset(self::$OWNERINACTIVE)) {
            self::$OWNERINACTIVE = new PipelineOpportunitiesListQueue('owner_inactive');
        }
        return self::$OWNERINACTIVE;
    }
    public static function WON(): PipelineOpportunitiesListQueue
    {
        if (!isset(self::$WON)) {
            self::$WON = new PipelineOpportunitiesListQueue('won');
        }
        return self::$WON;
    }
    public static function LOST(): PipelineOpportunitiesListQueue
    {
        if (!isset(self::$LOST)) {
            self::$LOST = new PipelineOpportunitiesListQueue('lost');
        }
        return self::$LOST;
    }
    public static function TRASH(): PipelineOpportunitiesListQueue
    {
        if (!isset(self::$TRASH)) {
            self::$TRASH = new PipelineOpportunitiesListQueue('trash');
        }
        return self::$TRASH;
    }
}
