<?php

namespace Revenexx\Enums;

use JsonSerializable;

class IntegrationsGetDeadLettersSummaryStatus implements JsonSerializable
{
    private static IntegrationsGetDeadLettersSummaryStatus $PENDING;
    private static IntegrationsGetDeadLettersSummaryStatus $REPLAYED;
    private static IntegrationsGetDeadLettersSummaryStatus $DISCARDED;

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

    public static function PENDING(): IntegrationsGetDeadLettersSummaryStatus
    {
        if (!isset(self::$PENDING)) {
            self::$PENDING = new IntegrationsGetDeadLettersSummaryStatus('pending');
        }
        return self::$PENDING;
    }
    public static function REPLAYED(): IntegrationsGetDeadLettersSummaryStatus
    {
        if (!isset(self::$REPLAYED)) {
            self::$REPLAYED = new IntegrationsGetDeadLettersSummaryStatus('replayed');
        }
        return self::$REPLAYED;
    }
    public static function DISCARDED(): IntegrationsGetDeadLettersSummaryStatus
    {
        if (!isset(self::$DISCARDED)) {
            self::$DISCARDED = new IntegrationsGetDeadLettersSummaryStatus('discarded');
        }
        return self::$DISCARDED;
    }
}
