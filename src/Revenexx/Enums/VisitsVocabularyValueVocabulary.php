<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsVocabularyValueVocabulary implements JsonSerializable
{
    private static VisitsVocabularyValueVocabulary $PURPOSE;
    private static VisitsVocabularyValueVocabulary $OUTCOME;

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

    public static function PURPOSE(): VisitsVocabularyValueVocabulary
    {
        if (!isset(self::$PURPOSE)) {
            self::$PURPOSE = new VisitsVocabularyValueVocabulary('purpose');
        }
        return self::$PURPOSE;
    }
    public static function OUTCOME(): VisitsVocabularyValueVocabulary
    {
        if (!isset(self::$OUTCOME)) {
            self::$OUTCOME = new VisitsVocabularyValueVocabulary('outcome');
        }
        return self::$OUTCOME;
    }
}
