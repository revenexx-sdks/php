<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PromotionVocabularySource implements JsonSerializable
{
    private static PromotionVocabularySource $SCHEMA;
    private static PromotionVocabularySource $APP;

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

    public static function SCHEMA(): PromotionVocabularySource
    {
        if (!isset(self::$SCHEMA)) {
            self::$SCHEMA = new PromotionVocabularySource('schema');
        }
        return self::$SCHEMA;
    }
    public static function APP(): PromotionVocabularySource
    {
        if (!isset(self::$APP)) {
            self::$APP = new PromotionVocabularySource('app');
        }
        return self::$APP;
    }
}
