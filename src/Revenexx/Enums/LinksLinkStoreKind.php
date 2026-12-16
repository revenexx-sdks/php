<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LinksLinkStoreKind implements JsonSerializable
{
    private static LinksLinkStoreKind $SHORT;
    private static LinksLinkStoreKind $FIXED;
    private static LinksLinkStoreKind $REDIRECTRULE;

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

    public static function SHORT(): LinksLinkStoreKind
    {
        if (!isset(self::$SHORT)) {
            self::$SHORT = new LinksLinkStoreKind('short');
        }
        return self::$SHORT;
    }
    public static function FIXED(): LinksLinkStoreKind
    {
        if (!isset(self::$FIXED)) {
            self::$FIXED = new LinksLinkStoreKind('fixed');
        }
        return self::$FIXED;
    }
    public static function REDIRECTRULE(): LinksLinkStoreKind
    {
        if (!isset(self::$REDIRECTRULE)) {
            self::$REDIRECTRULE = new LinksLinkStoreKind('redirect_rule');
        }
        return self::$REDIRECTRULE;
    }
}
