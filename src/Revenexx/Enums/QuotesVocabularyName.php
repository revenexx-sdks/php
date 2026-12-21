<?php

namespace Revenexx\Enums;

use JsonSerializable;

class QuotesVocabularyName implements JsonSerializable
{
    private static QuotesVocabularyName $ACTOR;
    private static QuotesVocabularyName $ATTACHMENTDIRECTION;
    private static QuotesVocabularyName $EVENTKIND;
    private static QuotesVocabularyName $ITEMDECISION;
    private static QuotesVocabularyName $PRICEREASON;
    private static QuotesVocabularyName $QUOTEORIGIN;
    private static QuotesVocabularyName $QUOTESTATUS;
    private static QuotesVocabularyName $RELEASESTATUS;
    private static QuotesVocabularyName $VISIBILITY;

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

    public static function ACTOR(): QuotesVocabularyName
    {
        if (!isset(self::$ACTOR)) {
            self::$ACTOR = new QuotesVocabularyName('actor');
        }
        return self::$ACTOR;
    }
    public static function ATTACHMENTDIRECTION(): QuotesVocabularyName
    {
        if (!isset(self::$ATTACHMENTDIRECTION)) {
            self::$ATTACHMENTDIRECTION = new QuotesVocabularyName('attachment-direction');
        }
        return self::$ATTACHMENTDIRECTION;
    }
    public static function EVENTKIND(): QuotesVocabularyName
    {
        if (!isset(self::$EVENTKIND)) {
            self::$EVENTKIND = new QuotesVocabularyName('event-kind');
        }
        return self::$EVENTKIND;
    }
    public static function ITEMDECISION(): QuotesVocabularyName
    {
        if (!isset(self::$ITEMDECISION)) {
            self::$ITEMDECISION = new QuotesVocabularyName('item-decision');
        }
        return self::$ITEMDECISION;
    }
    public static function PRICEREASON(): QuotesVocabularyName
    {
        if (!isset(self::$PRICEREASON)) {
            self::$PRICEREASON = new QuotesVocabularyName('price-reason');
        }
        return self::$PRICEREASON;
    }
    public static function QUOTEORIGIN(): QuotesVocabularyName
    {
        if (!isset(self::$QUOTEORIGIN)) {
            self::$QUOTEORIGIN = new QuotesVocabularyName('quote-origin');
        }
        return self::$QUOTEORIGIN;
    }
    public static function QUOTESTATUS(): QuotesVocabularyName
    {
        if (!isset(self::$QUOTESTATUS)) {
            self::$QUOTESTATUS = new QuotesVocabularyName('quote-status');
        }
        return self::$QUOTESTATUS;
    }
    public static function RELEASESTATUS(): QuotesVocabularyName
    {
        if (!isset(self::$RELEASESTATUS)) {
            self::$RELEASESTATUS = new QuotesVocabularyName('release-status');
        }
        return self::$RELEASESTATUS;
    }
    public static function VISIBILITY(): QuotesVocabularyName
    {
        if (!isset(self::$VISIBILITY)) {
            self::$VISIBILITY = new QuotesVocabularyName('visibility');
        }
        return self::$VISIBILITY;
    }
}
