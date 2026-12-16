<?php

namespace Revenexx\Enums;

use JsonSerializable;

class QuoteDetailReleaseStatus implements JsonSerializable
{
    private static QuoteDetailReleaseStatus $REQUESTED;
    private static QuoteDetailReleaseStatus $RELEASED;
    private static QuoteDetailReleaseStatus $DECLINED;
    private static QuoteDetailReleaseStatus $LAPSED;
    private static QuoteDetailReleaseStatus $USED;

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

    public static function REQUESTED(): QuoteDetailReleaseStatus
    {
        if (!isset(self::$REQUESTED)) {
            self::$REQUESTED = new QuoteDetailReleaseStatus('requested');
        }
        return self::$REQUESTED;
    }
    public static function RELEASED(): QuoteDetailReleaseStatus
    {
        if (!isset(self::$RELEASED)) {
            self::$RELEASED = new QuoteDetailReleaseStatus('released');
        }
        return self::$RELEASED;
    }
    public static function DECLINED(): QuoteDetailReleaseStatus
    {
        if (!isset(self::$DECLINED)) {
            self::$DECLINED = new QuoteDetailReleaseStatus('declined');
        }
        return self::$DECLINED;
    }
    public static function LAPSED(): QuoteDetailReleaseStatus
    {
        if (!isset(self::$LAPSED)) {
            self::$LAPSED = new QuoteDetailReleaseStatus('lapsed');
        }
        return self::$LAPSED;
    }
    public static function USED(): QuoteDetailReleaseStatus
    {
        if (!isset(self::$USED)) {
            self::$USED = new QuoteDetailReleaseStatus('used');
        }
        return self::$USED;
    }
}
