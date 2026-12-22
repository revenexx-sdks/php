<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsMappingsUpdateRelation implements JsonSerializable
{
    private static ClassificationsMappingsUpdateRelation $EXACT;
    private static ClassificationsMappingsUpdateRelation $BROADER;
    private static ClassificationsMappingsUpdateRelation $NARROWER;
    private static ClassificationsMappingsUpdateRelation $RELATED;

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

    public static function EXACT(): ClassificationsMappingsUpdateRelation
    {
        if (!isset(self::$EXACT)) {
            self::$EXACT = new ClassificationsMappingsUpdateRelation('exact');
        }
        return self::$EXACT;
    }
    public static function BROADER(): ClassificationsMappingsUpdateRelation
    {
        if (!isset(self::$BROADER)) {
            self::$BROADER = new ClassificationsMappingsUpdateRelation('broader');
        }
        return self::$BROADER;
    }
    public static function NARROWER(): ClassificationsMappingsUpdateRelation
    {
        if (!isset(self::$NARROWER)) {
            self::$NARROWER = new ClassificationsMappingsUpdateRelation('narrower');
        }
        return self::$NARROWER;
    }
    public static function RELATED(): ClassificationsMappingsUpdateRelation
    {
        if (!isset(self::$RELATED)) {
            self::$RELATED = new ClassificationsMappingsUpdateRelation('related');
        }
        return self::$RELATED;
    }
}
