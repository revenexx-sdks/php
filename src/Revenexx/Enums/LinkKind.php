<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LinkKind implements JsonSerializable
{
    private static LinkKind $SHORT;
    private static LinkKind $FIXED;
    private static LinkKind $REDIRECTRULE;
    private static LinkKind $PRODUCT;
    private static LinkKind $APP;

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

    public static function SHORT(): LinkKind
    {
        if (!isset(self::$SHORT)) {
            self::$SHORT = new LinkKind('short');
        }
        return self::$SHORT;
    }
    public static function FIXED(): LinkKind
    {
        if (!isset(self::$FIXED)) {
            self::$FIXED = new LinkKind('fixed');
        }
        return self::$FIXED;
    }
    public static function REDIRECTRULE(): LinkKind
    {
        if (!isset(self::$REDIRECTRULE)) {
            self::$REDIRECTRULE = new LinkKind('redirect_rule');
        }
        return self::$REDIRECTRULE;
    }
    public static function PRODUCT(): LinkKind
    {
        if (!isset(self::$PRODUCT)) {
            self::$PRODUCT = new LinkKind('product');
        }
        return self::$PRODUCT;
    }
    public static function APP(): LinkKind
    {
        if (!isset(self::$APP)) {
            self::$APP = new LinkKind('app');
        }
        return self::$APP;
    }
}
