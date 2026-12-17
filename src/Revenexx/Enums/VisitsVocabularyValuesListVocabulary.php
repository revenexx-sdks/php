<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsVocabularyValuesListVocabulary implements JsonSerializable
{
    private static VisitsVocabularyValuesListVocabulary $PURPOSE;
    private static VisitsVocabularyValuesListVocabulary $OUTCOME;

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

    public static function PURPOSE(): VisitsVocabularyValuesListVocabulary
    {
        if (!isset(self::$PURPOSE)) {
            self::$PURPOSE = new VisitsVocabularyValuesListVocabulary('purpose');
        }
        return self::$PURPOSE;
    }
    public static function OUTCOME(): VisitsVocabularyValuesListVocabulary
    {
        if (!isset(self::$OUTCOME)) {
            self::$OUTCOME = new VisitsVocabularyValuesListVocabulary('outcome');
        }
        return self::$OUTCOME;
    }
}
