<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MappingRelation implements JsonSerializable
{
    private static MappingRelation $EXACT;
    private static MappingRelation $BROADER;
    private static MappingRelation $NARROWER;
    private static MappingRelation $RELATED;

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

    public static function EXACT(): MappingRelation
    {
        if (!isset(self::$EXACT)) {
            self::$EXACT = new MappingRelation('exact');
        }
        return self::$EXACT;
    }
    public static function BROADER(): MappingRelation
    {
        if (!isset(self::$BROADER)) {
            self::$BROADER = new MappingRelation('broader');
        }
        return self::$BROADER;
    }
    public static function NARROWER(): MappingRelation
    {
        if (!isset(self::$NARROWER)) {
            self::$NARROWER = new MappingRelation('narrower');
        }
        return self::$NARROWER;
    }
    public static function RELATED(): MappingRelation
    {
        if (!isset(self::$RELATED)) {
            self::$RELATED = new MappingRelation('related');
        }
        return self::$RELATED;
    }
}
