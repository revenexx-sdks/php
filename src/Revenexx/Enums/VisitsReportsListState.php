<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsReportsListState implements JsonSerializable
{
    private static VisitsReportsListState $DRAFT;
    private static VisitsReportsListState $SUBMITTED;
    private static VisitsReportsListState $SUPERSEDED;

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

    public static function DRAFT(): VisitsReportsListState
    {
        if (!isset(self::$DRAFT)) {
            self::$DRAFT = new VisitsReportsListState('draft');
        }
        return self::$DRAFT;
    }
    public static function SUBMITTED(): VisitsReportsListState
    {
        if (!isset(self::$SUBMITTED)) {
            self::$SUBMITTED = new VisitsReportsListState('submitted');
        }
        return self::$SUBMITTED;
    }
    public static function SUPERSEDED(): VisitsReportsListState
    {
        if (!isset(self::$SUPERSEDED)) {
            self::$SUPERSEDED = new VisitsReportsListState('superseded');
        }
        return self::$SUPERSEDED;
    }
}
