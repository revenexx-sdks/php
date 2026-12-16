<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CustomersVocabularyDefaultTone implements JsonSerializable
{
    private static CustomersVocabularyDefaultTone $NEUTRAL;
    private static CustomersVocabularyDefaultTone $INFO;
    private static CustomersVocabularyDefaultTone $SUCCESS;
    private static CustomersVocabularyDefaultTone $WARNING;
    private static CustomersVocabularyDefaultTone $DANGER;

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

    public static function NEUTRAL(): CustomersVocabularyDefaultTone
    {
        if (!isset(self::$NEUTRAL)) {
            self::$NEUTRAL = new CustomersVocabularyDefaultTone('neutral');
        }
        return self::$NEUTRAL;
    }
    public static function INFO(): CustomersVocabularyDefaultTone
    {
        if (!isset(self::$INFO)) {
            self::$INFO = new CustomersVocabularyDefaultTone('info');
        }
        return self::$INFO;
    }
    public static function SUCCESS(): CustomersVocabularyDefaultTone
    {
        if (!isset(self::$SUCCESS)) {
            self::$SUCCESS = new CustomersVocabularyDefaultTone('success');
        }
        return self::$SUCCESS;
    }
    public static function WARNING(): CustomersVocabularyDefaultTone
    {
        if (!isset(self::$WARNING)) {
            self::$WARNING = new CustomersVocabularyDefaultTone('warning');
        }
        return self::$WARNING;
    }
    public static function DANGER(): CustomersVocabularyDefaultTone
    {
        if (!isset(self::$DANGER)) {
            self::$DANGER = new CustomersVocabularyDefaultTone('danger');
        }
        return self::$DANGER;
    }
}
