<?php

namespace Revenexx\Enums;

use JsonSerializable;

class DocumentVocabularyName implements JsonSerializable
{
    private static DocumentVocabularyName $CATALOGACCESS;
    private static DocumentVocabularyName $KINDS;
    private static DocumentVocabularyName $MATERIALCATEGORIES;
    private static DocumentVocabularyName $VISIBILITIES;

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

    public static function CATALOGACCESS(): DocumentVocabularyName
    {
        if (!isset(self::$CATALOGACCESS)) {
            self::$CATALOGACCESS = new DocumentVocabularyName('catalog-access');
        }
        return self::$CATALOGACCESS;
    }
    public static function KINDS(): DocumentVocabularyName
    {
        if (!isset(self::$KINDS)) {
            self::$KINDS = new DocumentVocabularyName('kinds');
        }
        return self::$KINDS;
    }
    public static function MATERIALCATEGORIES(): DocumentVocabularyName
    {
        if (!isset(self::$MATERIALCATEGORIES)) {
            self::$MATERIALCATEGORIES = new DocumentVocabularyName('material-categories');
        }
        return self::$MATERIALCATEGORIES;
    }
    public static function VISIBILITIES(): DocumentVocabularyName
    {
        if (!isset(self::$VISIBILITIES)) {
            self::$VISIBILITIES = new DocumentVocabularyName('visibilities');
        }
        return self::$VISIBILITIES;
    }
}
