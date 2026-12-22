<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AvatarsGetBrowserCode implements JsonSerializable
{
    private static AvatarsGetBrowserCode $AA;
    private static AvatarsGetBrowserCode $AN;
    private static AvatarsGetBrowserCode $CH;
    private static AvatarsGetBrowserCode $CI;
    private static AvatarsGetBrowserCode $CM;
    private static AvatarsGetBrowserCode $CR;
    private static AvatarsGetBrowserCode $FF;
    private static AvatarsGetBrowserCode $SF;
    private static AvatarsGetBrowserCode $MF;
    private static AvatarsGetBrowserCode $PS;
    private static AvatarsGetBrowserCode $OI;
    private static AvatarsGetBrowserCode $OM;
    private static AvatarsGetBrowserCode $OP;
    private static AvatarsGetBrowserCode $ON;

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

    public static function AA(): AvatarsGetBrowserCode
    {
        if (!isset(self::$AA)) {
            self::$AA = new AvatarsGetBrowserCode('aa');
        }
        return self::$AA;
    }
    public static function AN(): AvatarsGetBrowserCode
    {
        if (!isset(self::$AN)) {
            self::$AN = new AvatarsGetBrowserCode('an');
        }
        return self::$AN;
    }
    public static function CH(): AvatarsGetBrowserCode
    {
        if (!isset(self::$CH)) {
            self::$CH = new AvatarsGetBrowserCode('ch');
        }
        return self::$CH;
    }
    public static function CI(): AvatarsGetBrowserCode
    {
        if (!isset(self::$CI)) {
            self::$CI = new AvatarsGetBrowserCode('ci');
        }
        return self::$CI;
    }
    public static function CM(): AvatarsGetBrowserCode
    {
        if (!isset(self::$CM)) {
            self::$CM = new AvatarsGetBrowserCode('cm');
        }
        return self::$CM;
    }
    public static function CR(): AvatarsGetBrowserCode
    {
        if (!isset(self::$CR)) {
            self::$CR = new AvatarsGetBrowserCode('cr');
        }
        return self::$CR;
    }
    public static function FF(): AvatarsGetBrowserCode
    {
        if (!isset(self::$FF)) {
            self::$FF = new AvatarsGetBrowserCode('ff');
        }
        return self::$FF;
    }
    public static function SF(): AvatarsGetBrowserCode
    {
        if (!isset(self::$SF)) {
            self::$SF = new AvatarsGetBrowserCode('sf');
        }
        return self::$SF;
    }
    public static function MF(): AvatarsGetBrowserCode
    {
        if (!isset(self::$MF)) {
            self::$MF = new AvatarsGetBrowserCode('mf');
        }
        return self::$MF;
    }
    public static function PS(): AvatarsGetBrowserCode
    {
        if (!isset(self::$PS)) {
            self::$PS = new AvatarsGetBrowserCode('ps');
        }
        return self::$PS;
    }
    public static function OI(): AvatarsGetBrowserCode
    {
        if (!isset(self::$OI)) {
            self::$OI = new AvatarsGetBrowserCode('oi');
        }
        return self::$OI;
    }
    public static function OM(): AvatarsGetBrowserCode
    {
        if (!isset(self::$OM)) {
            self::$OM = new AvatarsGetBrowserCode('om');
        }
        return self::$OM;
    }
    public static function OP(): AvatarsGetBrowserCode
    {
        if (!isset(self::$OP)) {
            self::$OP = new AvatarsGetBrowserCode('op');
        }
        return self::$OP;
    }
    public static function ON(): AvatarsGetBrowserCode
    {
        if (!isset(self::$ON)) {
            self::$ON = new AvatarsGetBrowserCode('on');
        }
        return self::$ON;
    }
}
