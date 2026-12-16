<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HighlightsAssignReportClassFeatures implements JsonSerializable
{
    private static HighlightsAssignReportClassFeatures $READ;
    private static HighlightsAssignReportClassFeatures $UNAVAILABLE;
    private static HighlightsAssignReportClassFeatures $NOTNEEDED;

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

    public static function READ(): HighlightsAssignReportClassFeatures
    {
        if (!isset(self::$READ)) {
            self::$READ = new HighlightsAssignReportClassFeatures('read');
        }
        return self::$READ;
    }
    public static function UNAVAILABLE(): HighlightsAssignReportClassFeatures
    {
        if (!isset(self::$UNAVAILABLE)) {
            self::$UNAVAILABLE = new HighlightsAssignReportClassFeatures('unavailable');
        }
        return self::$UNAVAILABLE;
    }
    public static function NOTNEEDED(): HighlightsAssignReportClassFeatures
    {
        if (!isset(self::$NOTNEEDED)) {
            self::$NOTNEEDED = new HighlightsAssignReportClassFeatures('not_needed');
        }
        return self::$NOTNEEDED;
    }
}
