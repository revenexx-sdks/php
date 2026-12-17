<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PipelineOpportunitiesListStatus implements JsonSerializable
{
    private static PipelineOpportunitiesListStatus $OPEN;
    private static PipelineOpportunitiesListStatus $WON;
    private static PipelineOpportunitiesListStatus $LOST;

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

    public static function OPEN(): PipelineOpportunitiesListStatus
    {
        if (!isset(self::$OPEN)) {
            self::$OPEN = new PipelineOpportunitiesListStatus('open');
        }
        return self::$OPEN;
    }
    public static function WON(): PipelineOpportunitiesListStatus
    {
        if (!isset(self::$WON)) {
            self::$WON = new PipelineOpportunitiesListStatus('won');
        }
        return self::$WON;
    }
    public static function LOST(): PipelineOpportunitiesListStatus
    {
        if (!isset(self::$LOST)) {
            self::$LOST = new PipelineOpportunitiesListStatus('lost');
        }
        return self::$LOST;
    }
}
