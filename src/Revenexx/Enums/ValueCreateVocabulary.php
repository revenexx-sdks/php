<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ValueCreateVocabulary implements JsonSerializable
{
    private static ValueCreateVocabulary $LOSTREASONS;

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

    public static function LOSTREASONS(): ValueCreateVocabulary
    {
        if (!isset(self::$LOSTREASONS)) {
            self::$LOSTREASONS = new ValueCreateVocabulary('lost_reasons');
        }
        return self::$LOSTREASONS;
    }
}
