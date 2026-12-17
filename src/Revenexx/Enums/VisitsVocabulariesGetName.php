<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsVocabulariesGetName implements JsonSerializable
{
    private static VisitsVocabulariesGetName $PURPOSE;
    private static VisitsVocabulariesGetName $OUTCOME;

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

    public static function PURPOSE(): VisitsVocabulariesGetName
    {
        if (!isset(self::$PURPOSE)) {
            self::$PURPOSE = new VisitsVocabulariesGetName('purpose');
        }
        return self::$PURPOSE;
    }
    public static function OUTCOME(): VisitsVocabulariesGetName
    {
        if (!isset(self::$OUTCOME)) {
            self::$OUTCOME = new VisitsVocabulariesGetName('outcome');
        }
        return self::$OUTCOME;
    }
}
