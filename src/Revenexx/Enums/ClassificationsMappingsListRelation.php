<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsMappingsListRelation implements JsonSerializable
{
    private static ClassificationsMappingsListRelation $EXACT;
    private static ClassificationsMappingsListRelation $BROADER;
    private static ClassificationsMappingsListRelation $NARROWER;
    private static ClassificationsMappingsListRelation $RELATED;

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

    public static function EXACT(): ClassificationsMappingsListRelation
    {
        if (!isset(self::$EXACT)) {
            self::$EXACT = new ClassificationsMappingsListRelation('exact');
        }
        return self::$EXACT;
    }
    public static function BROADER(): ClassificationsMappingsListRelation
    {
        if (!isset(self::$BROADER)) {
            self::$BROADER = new ClassificationsMappingsListRelation('broader');
        }
        return self::$BROADER;
    }
    public static function NARROWER(): ClassificationsMappingsListRelation
    {
        if (!isset(self::$NARROWER)) {
            self::$NARROWER = new ClassificationsMappingsListRelation('narrower');
        }
        return self::$NARROWER;
    }
    public static function RELATED(): ClassificationsMappingsListRelation
    {
        if (!isset(self::$RELATED)) {
            self::$RELATED = new ClassificationsMappingsListRelation('related');
        }
        return self::$RELATED;
    }
}
