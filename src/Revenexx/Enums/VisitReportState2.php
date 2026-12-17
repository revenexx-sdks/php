<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitReportState2 implements JsonSerializable
{
    private static VisitReportState2 $DRAFT;
    private static VisitReportState2 $SUBMITTED;
    private static VisitReportState2 $SUPERSEDED;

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

    public static function DRAFT(): VisitReportState2
    {
        if (!isset(self::$DRAFT)) {
            self::$DRAFT = new VisitReportState2('draft');
        }
        return self::$DRAFT;
    }
    public static function SUBMITTED(): VisitReportState2
    {
        if (!isset(self::$SUBMITTED)) {
            self::$SUBMITTED = new VisitReportState2('submitted');
        }
        return self::$SUBMITTED;
    }
    public static function SUPERSEDED(): VisitReportState2
    {
        if (!isset(self::$SUPERSEDED)) {
            self::$SUPERSEDED = new VisitReportState2('superseded');
        }
        return self::$SUPERSEDED;
    }
}
