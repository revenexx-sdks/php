<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitReportState implements JsonSerializable
{
    private static VisitReportState $NONE;
    private static VisitReportState $DRAFT;
    private static VisitReportState $SUBMITTED;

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

    public static function NONE(): VisitReportState
    {
        if (!isset(self::$NONE)) {
            self::$NONE = new VisitReportState('none');
        }
        return self::$NONE;
    }
    public static function DRAFT(): VisitReportState
    {
        if (!isset(self::$DRAFT)) {
            self::$DRAFT = new VisitReportState('draft');
        }
        return self::$DRAFT;
    }
    public static function SUBMITTED(): VisitReportState
    {
        if (!isset(self::$SUBMITTED)) {
            self::$SUBMITTED = new VisitReportState('submitted');
        }
        return self::$SUBMITTED;
    }
}
