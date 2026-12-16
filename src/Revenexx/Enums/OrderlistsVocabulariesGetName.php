<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OrderlistsVocabulariesGetName implements JsonSerializable
{
    private static OrderlistsVocabulariesGetName $DIGESTSTATUSES;
    private static OrderlistsVocabulariesGetName $KINDS;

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

    public static function DIGESTSTATUSES(): OrderlistsVocabulariesGetName
    {
        if (!isset(self::$DIGESTSTATUSES)) {
            self::$DIGESTSTATUSES = new OrderlistsVocabulariesGetName('digest-statuses');
        }
        return self::$DIGESTSTATUSES;
    }
    public static function KINDS(): OrderlistsVocabulariesGetName
    {
        if (!isset(self::$KINDS)) {
            self::$KINDS = new OrderlistsVocabulariesGetName('kinds');
        }
        return self::$KINDS;
    }
}
