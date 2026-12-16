<?php

namespace Revenexx\Enums;

use JsonSerializable;

class Order implements JsonSerializable
{
    private static Order $GAP;
    private static Order $GAPASC;
    private static Order $GAPDESC;
    private static Order $FIGURE;
    private static Order $FIGUREASC;
    private static Order $FIGUREDESC;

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

    public static function GAP(): Order
    {
        if (!isset(self::$GAP)) {
            self::$GAP = new Order('gap');
        }
        return self::$GAP;
    }
    public static function GAPASC(): Order
    {
        if (!isset(self::$GAPASC)) {
            self::$GAPASC = new Order('gap.asc');
        }
        return self::$GAPASC;
    }
    public static function GAPDESC(): Order
    {
        if (!isset(self::$GAPDESC)) {
            self::$GAPDESC = new Order('gap.desc');
        }
        return self::$GAPDESC;
    }
    public static function FIGURE(): Order
    {
        if (!isset(self::$FIGURE)) {
            self::$FIGURE = new Order('figure');
        }
        return self::$FIGURE;
    }
    public static function FIGUREASC(): Order
    {
        if (!isset(self::$FIGUREASC)) {
            self::$FIGUREASC = new Order('figure.asc');
        }
        return self::$FIGUREASC;
    }
    public static function FIGUREDESC(): Order
    {
        if (!isset(self::$FIGUREDESC)) {
            self::$FIGUREDESC = new Order('figure.desc');
        }
        return self::$FIGUREDESC;
    }
}
