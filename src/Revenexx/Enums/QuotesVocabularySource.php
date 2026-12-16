<?php

namespace Revenexx\Enums;

use JsonSerializable;

class QuotesVocabularySource implements JsonSerializable
{
    private static QuotesVocabularySource $SCHEMA;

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

    public static function SCHEMA(): QuotesVocabularySource
    {
        if (!isset(self::$SCHEMA)) {
            self::$SCHEMA = new QuotesVocabularySource('schema');
        }
        return self::$SCHEMA;
    }
}
