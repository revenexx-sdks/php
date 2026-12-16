<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PromotionCopyEffectiveState implements JsonSerializable
{
    private static PromotionCopyEffectiveState $DRAFT;
    private static PromotionCopyEffectiveState $SCHEDULED;
    private static PromotionCopyEffectiveState $RUNNING;
    private static PromotionCopyEffectiveState $PAUSED;
    private static PromotionCopyEffectiveState $EXPIRED;
    private static PromotionCopyEffectiveState $ARCHIVED;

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

    public static function DRAFT(): PromotionCopyEffectiveState
    {
        if (!isset(self::$DRAFT)) {
            self::$DRAFT = new PromotionCopyEffectiveState('draft');
        }
        return self::$DRAFT;
    }
    public static function SCHEDULED(): PromotionCopyEffectiveState
    {
        if (!isset(self::$SCHEDULED)) {
            self::$SCHEDULED = new PromotionCopyEffectiveState('scheduled');
        }
        return self::$SCHEDULED;
    }
    public static function RUNNING(): PromotionCopyEffectiveState
    {
        if (!isset(self::$RUNNING)) {
            self::$RUNNING = new PromotionCopyEffectiveState('running');
        }
        return self::$RUNNING;
    }
    public static function PAUSED(): PromotionCopyEffectiveState
    {
        if (!isset(self::$PAUSED)) {
            self::$PAUSED = new PromotionCopyEffectiveState('paused');
        }
        return self::$PAUSED;
    }
    public static function EXPIRED(): PromotionCopyEffectiveState
    {
        if (!isset(self::$EXPIRED)) {
            self::$EXPIRED = new PromotionCopyEffectiveState('expired');
        }
        return self::$EXPIRED;
    }
    public static function ARCHIVED(): PromotionCopyEffectiveState
    {
        if (!isset(self::$ARCHIVED)) {
            self::$ARCHIVED = new PromotionCopyEffectiveState('archived');
        }
        return self::$ARCHIVED;
    }
}
