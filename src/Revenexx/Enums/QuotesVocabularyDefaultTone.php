<?php

namespace Revenexx\Enums;

use JsonSerializable;

class QuotesVocabularyDefaultTone implements JsonSerializable
{
    private static QuotesVocabularyDefaultTone $NEUTRAL;
    private static QuotesVocabularyDefaultTone $INFO;
    private static QuotesVocabularyDefaultTone $SUCCESS;
    private static QuotesVocabularyDefaultTone $WARNING;
    private static QuotesVocabularyDefaultTone $DANGER;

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

    public static function NEUTRAL(): QuotesVocabularyDefaultTone
    {
        if (!isset(self::$NEUTRAL)) {
            self::$NEUTRAL = new QuotesVocabularyDefaultTone('neutral');
        }
        return self::$NEUTRAL;
    }
    public static function INFO(): QuotesVocabularyDefaultTone
    {
        if (!isset(self::$INFO)) {
            self::$INFO = new QuotesVocabularyDefaultTone('info');
        }
        return self::$INFO;
    }
    public static function SUCCESS(): QuotesVocabularyDefaultTone
    {
        if (!isset(self::$SUCCESS)) {
            self::$SUCCESS = new QuotesVocabularyDefaultTone('success');
        }
        return self::$SUCCESS;
    }
    public static function WARNING(): QuotesVocabularyDefaultTone
    {
        if (!isset(self::$WARNING)) {
            self::$WARNING = new QuotesVocabularyDefaultTone('warning');
        }
        return self::$WARNING;
    }
    public static function DANGER(): QuotesVocabularyDefaultTone
    {
        if (!isset(self::$DANGER)) {
            self::$DANGER = new QuotesVocabularyDefaultTone('danger');
        }
        return self::$DANGER;
    }
}
