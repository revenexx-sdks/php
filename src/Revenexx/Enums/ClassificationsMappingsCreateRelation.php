<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsMappingsCreateRelation implements JsonSerializable
{
    private static ClassificationsMappingsCreateRelation $EXACT;
    private static ClassificationsMappingsCreateRelation $BROADER;
    private static ClassificationsMappingsCreateRelation $NARROWER;
    private static ClassificationsMappingsCreateRelation $RELATED;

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

    public static function EXACT(): ClassificationsMappingsCreateRelation
    {
        if (!isset(self::$EXACT)) {
            self::$EXACT = new ClassificationsMappingsCreateRelation('exact');
        }
        return self::$EXACT;
    }
    public static function BROADER(): ClassificationsMappingsCreateRelation
    {
        if (!isset(self::$BROADER)) {
            self::$BROADER = new ClassificationsMappingsCreateRelation('broader');
        }
        return self::$BROADER;
    }
    public static function NARROWER(): ClassificationsMappingsCreateRelation
    {
        if (!isset(self::$NARROWER)) {
            self::$NARROWER = new ClassificationsMappingsCreateRelation('narrower');
        }
        return self::$NARROWER;
    }
    public static function RELATED(): ClassificationsMappingsCreateRelation
    {
        if (!isset(self::$RELATED)) {
            self::$RELATED = new ClassificationsMappingsCreateRelation('related');
        }
        return self::$RELATED;
    }
}
