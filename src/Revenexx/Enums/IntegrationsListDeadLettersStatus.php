<?php

namespace Revenexx\Enums;

use JsonSerializable;

class IntegrationsListDeadLettersStatus implements JsonSerializable
{
    private static IntegrationsListDeadLettersStatus $PENDING;
    private static IntegrationsListDeadLettersStatus $REPLAYED;
    private static IntegrationsListDeadLettersStatus $DISCARDED;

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

    public static function PENDING(): IntegrationsListDeadLettersStatus
    {
        if (!isset(self::$PENDING)) {
            self::$PENDING = new IntegrationsListDeadLettersStatus('pending');
        }
        return self::$PENDING;
    }
    public static function REPLAYED(): IntegrationsListDeadLettersStatus
    {
        if (!isset(self::$REPLAYED)) {
            self::$REPLAYED = new IntegrationsListDeadLettersStatus('replayed');
        }
        return self::$REPLAYED;
    }
    public static function DISCARDED(): IntegrationsListDeadLettersStatus
    {
        if (!isset(self::$DISCARDED)) {
            self::$DISCARDED = new IntegrationsListDeadLettersStatus('discarded');
        }
        return self::$DISCARDED;
    }
}
