<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VocabularyValueVocabulary implements JsonSerializable
{
    private static VocabularyValueVocabulary $LOSTREASONS;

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

    public static function LOSTREASONS(): VocabularyValueVocabulary
    {
        if (!isset(self::$LOSTREASONS)) {
            self::$LOSTREASONS = new VocabularyValueVocabulary('lost_reasons');
        }
        return self::$LOSTREASONS;
    }
}
