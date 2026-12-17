<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PipelineOpportunitiesListOrder implements JsonSerializable
{
    private static PipelineOpportunitiesListOrder $EXPECTEDCLOSEONASC;
    private static PipelineOpportunitiesListOrder $EXPECTEDCLOSEONDESC;
    private static PipelineOpportunitiesListOrder $CREATEDATASC;
    private static PipelineOpportunitiesListOrder $CREATEDATDESC;
    private static PipelineOpportunitiesListOrder $UPDATEDATASC;
    private static PipelineOpportunitiesListOrder $UPDATEDATDESC;
    private static PipelineOpportunitiesListOrder $STAGECHANGEDATASC;
    private static PipelineOpportunitiesListOrder $STAGECHANGEDATDESC;
    private static PipelineOpportunitiesListOrder $VALUEASC;
    private static PipelineOpportunitiesListOrder $VALUEDESC;
    private static PipelineOpportunitiesListOrder $NUMBERASC;
    private static PipelineOpportunitiesListOrder $NUMBERDESC;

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

    public static function EXPECTEDCLOSEONASC(): PipelineOpportunitiesListOrder
    {
        if (!isset(self::$EXPECTEDCLOSEONASC)) {
            self::$EXPECTEDCLOSEONASC = new PipelineOpportunitiesListOrder('expected_close_on.asc');
        }
        return self::$EXPECTEDCLOSEONASC;
    }
    public static function EXPECTEDCLOSEONDESC(): PipelineOpportunitiesListOrder
    {
        if (!isset(self::$EXPECTEDCLOSEONDESC)) {
            self::$EXPECTEDCLOSEONDESC = new PipelineOpportunitiesListOrder('expected_close_on.desc');
        }
        return self::$EXPECTEDCLOSEONDESC;
    }
    public static function CREATEDATASC(): PipelineOpportunitiesListOrder
    {
        if (!isset(self::$CREATEDATASC)) {
            self::$CREATEDATASC = new PipelineOpportunitiesListOrder('created_at.asc');
        }
        return self::$CREATEDATASC;
    }
    public static function CREATEDATDESC(): PipelineOpportunitiesListOrder
    {
        if (!isset(self::$CREATEDATDESC)) {
            self::$CREATEDATDESC = new PipelineOpportunitiesListOrder('created_at.desc');
        }
        return self::$CREATEDATDESC;
    }
    public static function UPDATEDATASC(): PipelineOpportunitiesListOrder
    {
        if (!isset(self::$UPDATEDATASC)) {
            self::$UPDATEDATASC = new PipelineOpportunitiesListOrder('updated_at.asc');
        }
        return self::$UPDATEDATASC;
    }
    public static function UPDATEDATDESC(): PipelineOpportunitiesListOrder
    {
        if (!isset(self::$UPDATEDATDESC)) {
            self::$UPDATEDATDESC = new PipelineOpportunitiesListOrder('updated_at.desc');
        }
        return self::$UPDATEDATDESC;
    }
    public static function STAGECHANGEDATASC(): PipelineOpportunitiesListOrder
    {
        if (!isset(self::$STAGECHANGEDATASC)) {
            self::$STAGECHANGEDATASC = new PipelineOpportunitiesListOrder('stage_changed_at.asc');
        }
        return self::$STAGECHANGEDATASC;
    }
    public static function STAGECHANGEDATDESC(): PipelineOpportunitiesListOrder
    {
        if (!isset(self::$STAGECHANGEDATDESC)) {
            self::$STAGECHANGEDATDESC = new PipelineOpportunitiesListOrder('stage_changed_at.desc');
        }
        return self::$STAGECHANGEDATDESC;
    }
    public static function VALUEASC(): PipelineOpportunitiesListOrder
    {
        if (!isset(self::$VALUEASC)) {
            self::$VALUEASC = new PipelineOpportunitiesListOrder('value.asc');
        }
        return self::$VALUEASC;
    }
    public static function VALUEDESC(): PipelineOpportunitiesListOrder
    {
        if (!isset(self::$VALUEDESC)) {
            self::$VALUEDESC = new PipelineOpportunitiesListOrder('value.desc');
        }
        return self::$VALUEDESC;
    }
    public static function NUMBERASC(): PipelineOpportunitiesListOrder
    {
        if (!isset(self::$NUMBERASC)) {
            self::$NUMBERASC = new PipelineOpportunitiesListOrder('number.asc');
        }
        return self::$NUMBERASC;
    }
    public static function NUMBERDESC(): PipelineOpportunitiesListOrder
    {
        if (!isset(self::$NUMBERDESC)) {
            self::$NUMBERDESC = new PipelineOpportunitiesListOrder('number.desc');
        }
        return self::$NUMBERDESC;
    }
}
