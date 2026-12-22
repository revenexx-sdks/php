<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsListReportState implements JsonSerializable
{
    private static VisitsListReportState $NONE;
    private static VisitsListReportState $DRAFT;
    private static VisitsListReportState $SUBMITTED;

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

    public static function NONE(): VisitsListReportState
    {
        if (!isset(self::$NONE)) {
            self::$NONE = new VisitsListReportState('none');
        }
        return self::$NONE;
    }
    public static function DRAFT(): VisitsListReportState
    {
        if (!isset(self::$DRAFT)) {
            self::$DRAFT = new VisitsListReportState('draft');
        }
        return self::$DRAFT;
    }
    public static function SUBMITTED(): VisitsListReportState
    {
        if (!isset(self::$SUBMITTED)) {
            self::$SUBMITTED = new VisitsListReportState('submitted');
        }
        return self::$SUBMITTED;
    }
}
