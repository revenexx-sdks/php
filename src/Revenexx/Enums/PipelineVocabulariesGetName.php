<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PipelineVocabulariesGetName implements JsonSerializable
{
    private static PipelineVocabulariesGetName $LOSTREASONS;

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

    public static function LOSTREASONS(): PipelineVocabulariesGetName
    {
        if (!isset(self::$LOSTREASONS)) {
            self::$LOSTREASONS = new PipelineVocabulariesGetName('lost_reasons');
        }
        return self::$LOSTREASONS;
    }
}
