<?php

namespace Revenexx\Enums;

use JsonSerializable;

class Relation implements JsonSerializable
{
    private static Relation $EXACT;
    private static Relation $BROADER;
    private static Relation $NARROWER;
    private static Relation $RELATED;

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

    public static function EXACT(): Relation
    {
        if (!isset(self::$EXACT)) {
            self::$EXACT = new Relation('exact');
        }
        return self::$EXACT;
    }
    public static function BROADER(): Relation
    {
        if (!isset(self::$BROADER)) {
            self::$BROADER = new Relation('broader');
        }
        return self::$BROADER;
    }
    public static function NARROWER(): Relation
    {
        if (!isset(self::$NARROWER)) {
            self::$NARROWER = new Relation('narrower');
        }
        return self::$NARROWER;
    }
    public static function RELATED(): Relation
    {
        if (!isset(self::$RELATED)) {
            self::$RELATED = new Relation('related');
        }
        return self::$RELATED;
    }
}
