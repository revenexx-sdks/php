<?php

namespace Revenexx\Enums;

use JsonSerializable;

class BannerDraftUpdateByIdRequestLayout implements JsonSerializable
{
    private static BannerDraftUpdateByIdRequestLayout $BOX;
    private static BannerDraftUpdateByIdRequestLayout $BAR;
    private static BannerDraftUpdateByIdRequestLayout $MODAL;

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

    public static function BOX(): BannerDraftUpdateByIdRequestLayout
    {
        if (!isset(self::$BOX)) {
            self::$BOX = new BannerDraftUpdateByIdRequestLayout('box');
        }
        return self::$BOX;
    }
    public static function BAR(): BannerDraftUpdateByIdRequestLayout
    {
        if (!isset(self::$BAR)) {
            self::$BAR = new BannerDraftUpdateByIdRequestLayout('bar');
        }
        return self::$BAR;
    }
    public static function MODAL(): BannerDraftUpdateByIdRequestLayout
    {
        if (!isset(self::$MODAL)) {
            self::$MODAL = new BannerDraftUpdateByIdRequestLayout('modal');
        }
        return self::$MODAL;
    }
}
