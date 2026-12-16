<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PromotionEndedEffectiveState implements JsonSerializable
{
    private static PromotionEndedEffectiveState $DRAFT;
    private static PromotionEndedEffectiveState $SCHEDULED;
    private static PromotionEndedEffectiveState $RUNNING;
    private static PromotionEndedEffectiveState $PAUSED;
    private static PromotionEndedEffectiveState $EXPIRED;
    private static PromotionEndedEffectiveState $ARCHIVED;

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

    public static function DRAFT(): PromotionEndedEffectiveState
    {
        if (!isset(self::$DRAFT)) {
            self::$DRAFT = new PromotionEndedEffectiveState('draft');
        }
        return self::$DRAFT;
    }
    public static function SCHEDULED(): PromotionEndedEffectiveState
    {
        if (!isset(self::$SCHEDULED)) {
            self::$SCHEDULED = new PromotionEndedEffectiveState('scheduled');
        }
        return self::$SCHEDULED;
    }
    public static function RUNNING(): PromotionEndedEffectiveState
    {
        if (!isset(self::$RUNNING)) {
            self::$RUNNING = new PromotionEndedEffectiveState('running');
        }
        return self::$RUNNING;
    }
    public static function PAUSED(): PromotionEndedEffectiveState
    {
        if (!isset(self::$PAUSED)) {
            self::$PAUSED = new PromotionEndedEffectiveState('paused');
        }
        return self::$PAUSED;
    }
    public static function EXPIRED(): PromotionEndedEffectiveState
    {
        if (!isset(self::$EXPIRED)) {
            self::$EXPIRED = new PromotionEndedEffectiveState('expired');
        }
        return self::$EXPIRED;
    }
    public static function ARCHIVED(): PromotionEndedEffectiveState
    {
        if (!isset(self::$ARCHIVED)) {
            self::$ARCHIVED = new PromotionEndedEffectiveState('archived');
        }
        return self::$ARCHIVED;
    }
}
