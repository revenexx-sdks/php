<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PromotionEndedStatus implements JsonSerializable
{
    private static PromotionEndedStatus $DRAFT;
    private static PromotionEndedStatus $ACTIVE;
    private static PromotionEndedStatus $PAUSED;
    private static PromotionEndedStatus $ARCHIVED;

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

    public static function DRAFT(): PromotionEndedStatus
    {
        if (!isset(self::$DRAFT)) {
            self::$DRAFT = new PromotionEndedStatus('draft');
        }
        return self::$DRAFT;
    }
    public static function ACTIVE(): PromotionEndedStatus
    {
        if (!isset(self::$ACTIVE)) {
            self::$ACTIVE = new PromotionEndedStatus('active');
        }
        return self::$ACTIVE;
    }
    public static function PAUSED(): PromotionEndedStatus
    {
        if (!isset(self::$PAUSED)) {
            self::$PAUSED = new PromotionEndedStatus('paused');
        }
        return self::$PAUSED;
    }
    public static function ARCHIVED(): PromotionEndedStatus
    {
        if (!isset(self::$ARCHIVED)) {
            self::$ARCHIVED = new PromotionEndedStatus('archived');
        }
        return self::$ARCHIVED;
    }
}
