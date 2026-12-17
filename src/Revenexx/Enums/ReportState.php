<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ReportState implements JsonSerializable
{
    private static ReportState $NONE;
    private static ReportState $DRAFT;
    private static ReportState $SUBMITTED;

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

    public static function NONE(): ReportState
    {
        if (!isset(self::$NONE)) {
            self::$NONE = new ReportState('none');
        }
        return self::$NONE;
    }
    public static function DRAFT(): ReportState
    {
        if (!isset(self::$DRAFT)) {
            self::$DRAFT = new ReportState('draft');
        }
        return self::$DRAFT;
    }
    public static function SUBMITTED(): ReportState
    {
        if (!isset(self::$SUBMITTED)) {
            self::$SUBMITTED = new ReportState('submitted');
        }
        return self::$SUBMITTED;
    }
}
