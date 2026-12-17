<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VocabularyValueCreateVocabulary implements JsonSerializable
{
    private static VocabularyValueCreateVocabulary $PURPOSE;
    private static VocabularyValueCreateVocabulary $OUTCOME;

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

    public static function PURPOSE(): VocabularyValueCreateVocabulary
    {
        if (!isset(self::$PURPOSE)) {
            self::$PURPOSE = new VocabularyValueCreateVocabulary('purpose');
        }
        return self::$PURPOSE;
    }
    public static function OUTCOME(): VocabularyValueCreateVocabulary
    {
        if (!isset(self::$OUTCOME)) {
            self::$OUTCOME = new VocabularyValueCreateVocabulary('outcome');
        }
        return self::$OUTCOME;
    }
}
