<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LinkInputKind implements JsonSerializable
{
    private static LinkInputKind $SHORT;
    private static LinkInputKind $FIXED;
    private static LinkInputKind $REDIRECTRULE;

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

    public static function SHORT(): LinkInputKind
    {
        if (!isset(self::$SHORT)) {
            self::$SHORT = new LinkInputKind('short');
        }
        return self::$SHORT;
    }
    public static function FIXED(): LinkInputKind
    {
        if (!isset(self::$FIXED)) {
            self::$FIXED = new LinkInputKind('fixed');
        }
        return self::$FIXED;
    }
    public static function REDIRECTRULE(): LinkInputKind
    {
        if (!isset(self::$REDIRECTRULE)) {
            self::$REDIRECTRULE = new LinkInputKind('redirect_rule');
        }
        return self::$REDIRECTRULE;
    }
}
