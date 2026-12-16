<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LinksQrDesignErrorCorrection implements JsonSerializable
{
    private static LinksQrDesignErrorCorrection $L;
    private static LinksQrDesignErrorCorrection $M;
    private static LinksQrDesignErrorCorrection $Q;
    private static LinksQrDesignErrorCorrection $H;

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

    public static function L(): LinksQrDesignErrorCorrection
    {
        if (!isset(self::$L)) {
            self::$L = new LinksQrDesignErrorCorrection('L');
        }
        return self::$L;
    }
    public static function M(): LinksQrDesignErrorCorrection
    {
        if (!isset(self::$M)) {
            self::$M = new LinksQrDesignErrorCorrection('M');
        }
        return self::$M;
    }
    public static function Q(): LinksQrDesignErrorCorrection
    {
        if (!isset(self::$Q)) {
            self::$Q = new LinksQrDesignErrorCorrection('Q');
        }
        return self::$Q;
    }
    public static function H(): LinksQrDesignErrorCorrection
    {
        if (!isset(self::$H)) {
            self::$H = new LinksQrDesignErrorCorrection('H');
        }
        return self::$H;
    }
}
