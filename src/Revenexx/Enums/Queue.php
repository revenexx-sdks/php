<?php

namespace Revenexx\Enums;

use JsonSerializable;

class Queue implements JsonSerializable
{
    private static Queue $OPEN;
    private static Queue $CLOSINGTHISMONTH;
    private static Queue $OVERDUE;
    private static Queue $STUCK;
    private static Queue $NEEDSATTENTION;
    private static Queue $UNASSIGNED;
    private static Queue $OWNERINACTIVE;
    private static Queue $WON;
    private static Queue $LOST;
    private static Queue $TRASH;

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

    public static function OPEN(): Queue
    {
        if (!isset(self::$OPEN)) {
            self::$OPEN = new Queue('open');
        }
        return self::$OPEN;
    }
    public static function CLOSINGTHISMONTH(): Queue
    {
        if (!isset(self::$CLOSINGTHISMONTH)) {
            self::$CLOSINGTHISMONTH = new Queue('closing_this_month');
        }
        return self::$CLOSINGTHISMONTH;
    }
    public static function OVERDUE(): Queue
    {
        if (!isset(self::$OVERDUE)) {
            self::$OVERDUE = new Queue('overdue');
        }
        return self::$OVERDUE;
    }
    public static function STUCK(): Queue
    {
        if (!isset(self::$STUCK)) {
            self::$STUCK = new Queue('stuck');
        }
        return self::$STUCK;
    }
    public static function NEEDSATTENTION(): Queue
    {
        if (!isset(self::$NEEDSATTENTION)) {
            self::$NEEDSATTENTION = new Queue('needs_attention');
        }
        return self::$NEEDSATTENTION;
    }
    public static function UNASSIGNED(): Queue
    {
        if (!isset(self::$UNASSIGNED)) {
            self::$UNASSIGNED = new Queue('unassigned');
        }
        return self::$UNASSIGNED;
    }
    public static function OWNERINACTIVE(): Queue
    {
        if (!isset(self::$OWNERINACTIVE)) {
            self::$OWNERINACTIVE = new Queue('owner_inactive');
        }
        return self::$OWNERINACTIVE;
    }
    public static function WON(): Queue
    {
        if (!isset(self::$WON)) {
            self::$WON = new Queue('won');
        }
        return self::$WON;
    }
    public static function LOST(): Queue
    {
        if (!isset(self::$LOST)) {
            self::$LOST = new Queue('lost');
        }
        return self::$LOST;
    }
    public static function TRASH(): Queue
    {
        if (!isset(self::$TRASH)) {
            self::$TRASH = new Queue('trash');
        }
        return self::$TRASH;
    }
}
