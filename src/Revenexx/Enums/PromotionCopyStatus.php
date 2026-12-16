<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PromotionCopyStatus implements JsonSerializable
{
    private static PromotionCopyStatus $DRAFT;
    private static PromotionCopyStatus $ACTIVE;
    private static PromotionCopyStatus $PAUSED;
    private static PromotionCopyStatus $ARCHIVED;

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

    public static function DRAFT(): PromotionCopyStatus
    {
        if (!isset(self::$DRAFT)) {
            self::$DRAFT = new PromotionCopyStatus('draft');
        }
        return self::$DRAFT;
    }
    public static function ACTIVE(): PromotionCopyStatus
    {
        if (!isset(self::$ACTIVE)) {
            self::$ACTIVE = new PromotionCopyStatus('active');
        }
        return self::$ACTIVE;
    }
    public static function PAUSED(): PromotionCopyStatus
    {
        if (!isset(self::$PAUSED)) {
            self::$PAUSED = new PromotionCopyStatus('paused');
        }
        return self::$PAUSED;
    }
    public static function ARCHIVED(): PromotionCopyStatus
    {
        if (!isset(self::$ARCHIVED)) {
            self::$ARCHIVED = new PromotionCopyStatus('archived');
        }
        return self::$ARCHIVED;
    }
}
