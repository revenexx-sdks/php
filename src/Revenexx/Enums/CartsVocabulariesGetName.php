<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CartsVocabulariesGetName implements JsonSerializable
{
    private static CartsVocabulariesGetName $IOAPPLYMODES;
    private static CartsVocabulariesGetName $IODIRECTIONS;
    private static CartsVocabulariesGetName $IOENTITIES;
    private static CartsVocabulariesGetName $IOFORMATS;
    private static CartsVocabulariesGetName $ITEMTYPES;
    private static CartsVocabulariesGetName $STATUSES;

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

    public static function IOAPPLYMODES(): CartsVocabulariesGetName
    {
        if (!isset(self::$IOAPPLYMODES)) {
            self::$IOAPPLYMODES = new CartsVocabulariesGetName('io-apply-modes');
        }
        return self::$IOAPPLYMODES;
    }
    public static function IODIRECTIONS(): CartsVocabulariesGetName
    {
        if (!isset(self::$IODIRECTIONS)) {
            self::$IODIRECTIONS = new CartsVocabulariesGetName('io-directions');
        }
        return self::$IODIRECTIONS;
    }
    public static function IOENTITIES(): CartsVocabulariesGetName
    {
        if (!isset(self::$IOENTITIES)) {
            self::$IOENTITIES = new CartsVocabulariesGetName('io-entities');
        }
        return self::$IOENTITIES;
    }
    public static function IOFORMATS(): CartsVocabulariesGetName
    {
        if (!isset(self::$IOFORMATS)) {
            self::$IOFORMATS = new CartsVocabulariesGetName('io-formats');
        }
        return self::$IOFORMATS;
    }
    public static function ITEMTYPES(): CartsVocabulariesGetName
    {
        if (!isset(self::$ITEMTYPES)) {
            self::$ITEMTYPES = new CartsVocabulariesGetName('item-types');
        }
        return self::$ITEMTYPES;
    }
    public static function STATUSES(): CartsVocabulariesGetName
    {
        if (!isset(self::$STATUSES)) {
            self::$STATUSES = new CartsVocabulariesGetName('statuses');
        }
        return self::$STATUSES;
    }
}
