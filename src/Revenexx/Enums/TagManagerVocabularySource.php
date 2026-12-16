<?php

namespace Revenexx\Enums;

use JsonSerializable;

class TagManagerVocabularySource implements JsonSerializable
{
    private static TagManagerVocabularySource $CODE;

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

    public static function CODE(): TagManagerVocabularySource
    {
        if (!isset(self::$CODE)) {
            self::$CODE = new TagManagerVocabularySource('code');
        }
        return self::$CODE;
    }
}
