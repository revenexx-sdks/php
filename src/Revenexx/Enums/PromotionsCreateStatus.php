<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PromotionsCreateStatus implements JsonSerializable
{
    private static PromotionsCreateStatus $DRAFT;
    private static PromotionsCreateStatus $ACTIVE;
    private static PromotionsCreateStatus $PAUSED;
    private static PromotionsCreateStatus $ARCHIVED;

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

    public static function DRAFT(): PromotionsCreateStatus
    {
        if (!isset(self::$DRAFT)) {
            self::$DRAFT = new PromotionsCreateStatus('draft');
        }
        return self::$DRAFT;
    }
    public static function ACTIVE(): PromotionsCreateStatus
    {
        if (!isset(self::$ACTIVE)) {
            self::$ACTIVE = new PromotionsCreateStatus('active');
        }
        return self::$ACTIVE;
    }
    public static function PAUSED(): PromotionsCreateStatus
    {
        if (!isset(self::$PAUSED)) {
            self::$PAUSED = new PromotionsCreateStatus('paused');
        }
        return self::$PAUSED;
    }
    public static function ARCHIVED(): PromotionsCreateStatus
    {
        if (!isset(self::$ARCHIVED)) {
            self::$ARCHIVED = new PromotionsCreateStatus('archived');
        }
        return self::$ARCHIVED;
    }
}
