<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VocabularyValueUpdateVocabulary implements JsonSerializable
{
    private static VocabularyValueUpdateVocabulary $PURPOSE;
    private static VocabularyValueUpdateVocabulary $OUTCOME;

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

    public static function PURPOSE(): VocabularyValueUpdateVocabulary
    {
        if (!isset(self::$PURPOSE)) {
            self::$PURPOSE = new VocabularyValueUpdateVocabulary('purpose');
        }
        return self::$PURPOSE;
    }
    public static function OUTCOME(): VocabularyValueUpdateVocabulary
    {
        if (!isset(self::$OUTCOME)) {
            self::$OUTCOME = new VocabularyValueUpdateVocabulary('outcome');
        }
        return self::$OUTCOME;
    }
}
