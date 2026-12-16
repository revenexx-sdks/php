<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MergeSourceStatus implements JsonSerializable
{
    private static MergeSourceStatus $LIVE;
    private static MergeSourceStatus $INTRASH;
    private static MergeSourceStatus $MERGED;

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

    public static function LIVE(): MergeSourceStatus
    {
        if (!isset(self::$LIVE)) {
            self::$LIVE = new MergeSourceStatus('live');
        }
        return self::$LIVE;
    }
    public static function INTRASH(): MergeSourceStatus
    {
        if (!isset(self::$INTRASH)) {
            self::$INTRASH = new MergeSourceStatus('in_trash');
        }
        return self::$INTRASH;
    }
    public static function MERGED(): MergeSourceStatus
    {
        if (!isset(self::$MERGED)) {
            self::$MERGED = new MergeSourceStatus('merged');
        }
        return self::$MERGED;
    }
}
