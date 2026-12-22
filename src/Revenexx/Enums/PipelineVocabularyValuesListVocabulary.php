<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PipelineVocabularyValuesListVocabulary implements JsonSerializable
{
    private static PipelineVocabularyValuesListVocabulary $LOSTREASONS;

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

    public static function LOSTREASONS(): PipelineVocabularyValuesListVocabulary
    {
        if (!isset(self::$LOSTREASONS)) {
            self::$LOSTREASONS = new PipelineVocabularyValuesListVocabulary('lost_reasons');
        }
        return self::$LOSTREASONS;
    }
}
