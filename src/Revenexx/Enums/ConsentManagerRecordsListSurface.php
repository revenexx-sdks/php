<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ConsentManagerRecordsListSurface implements JsonSerializable
{
    private static ConsentManagerRecordsListSurface $FIRSTLAYER;
    private static ConsentManagerRecordsListSurface $PREFERENCES;
    private static ConsentManagerRecordsListSurface $PRIVACYLINK;
    private static ConsentManagerRecordsListSurface $CONTENTGATE;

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

    public static function FIRSTLAYER(): ConsentManagerRecordsListSurface
    {
        if (!isset(self::$FIRSTLAYER)) {
            self::$FIRSTLAYER = new ConsentManagerRecordsListSurface('first_layer');
        }
        return self::$FIRSTLAYER;
    }
    public static function PREFERENCES(): ConsentManagerRecordsListSurface
    {
        if (!isset(self::$PREFERENCES)) {
            self::$PREFERENCES = new ConsentManagerRecordsListSurface('preferences');
        }
        return self::$PREFERENCES;
    }
    public static function PRIVACYLINK(): ConsentManagerRecordsListSurface
    {
        if (!isset(self::$PRIVACYLINK)) {
            self::$PRIVACYLINK = new ConsentManagerRecordsListSurface('privacy_link');
        }
        return self::$PRIVACYLINK;
    }
    public static function CONTENTGATE(): ConsentManagerRecordsListSurface
    {
        if (!isset(self::$CONTENTGATE)) {
            self::$CONTENTGATE = new ConsentManagerRecordsListSurface('content_gate');
        }
        return self::$CONTENTGATE;
    }
}
