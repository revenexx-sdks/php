<?php

namespace Revenexx\Enums;

use JsonSerializable;

class TagManagerVocabulariesGetName implements JsonSerializable
{
    private static TagManagerVocabulariesGetName $TAGKINDS;
    private static TagManagerVocabulariesGetName $LOADTIMINGS;
    private static TagManagerVocabulariesGetName $TRIGGERKINDS;
    private static TagManagerVocabulariesGetName $VARIABLEKINDS;
    private static TagManagerVocabulariesGetName $PAGETYPES;
    private static TagManagerVocabulariesGetName $CHECKREASONS;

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

    public static function TAGKINDS(): TagManagerVocabulariesGetName
    {
        if (!isset(self::$TAGKINDS)) {
            self::$TAGKINDS = new TagManagerVocabulariesGetName('tag-kinds');
        }
        return self::$TAGKINDS;
    }
    public static function LOADTIMINGS(): TagManagerVocabulariesGetName
    {
        if (!isset(self::$LOADTIMINGS)) {
            self::$LOADTIMINGS = new TagManagerVocabulariesGetName('load-timings');
        }
        return self::$LOADTIMINGS;
    }
    public static function TRIGGERKINDS(): TagManagerVocabulariesGetName
    {
        if (!isset(self::$TRIGGERKINDS)) {
            self::$TRIGGERKINDS = new TagManagerVocabulariesGetName('trigger-kinds');
        }
        return self::$TRIGGERKINDS;
    }
    public static function VARIABLEKINDS(): TagManagerVocabulariesGetName
    {
        if (!isset(self::$VARIABLEKINDS)) {
            self::$VARIABLEKINDS = new TagManagerVocabulariesGetName('variable-kinds');
        }
        return self::$VARIABLEKINDS;
    }
    public static function PAGETYPES(): TagManagerVocabulariesGetName
    {
        if (!isset(self::$PAGETYPES)) {
            self::$PAGETYPES = new TagManagerVocabulariesGetName('page-types');
        }
        return self::$PAGETYPES;
    }
    public static function CHECKREASONS(): TagManagerVocabulariesGetName
    {
        if (!isset(self::$CHECKREASONS)) {
            self::$CHECKREASONS = new TagManagerVocabulariesGetName('check-reasons');
        }
        return self::$CHECKREASONS;
    }
}
