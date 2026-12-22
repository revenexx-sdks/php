<?php

namespace Revenexx\Enums;

use JsonSerializable;

class UpdateProfileFormat implements JsonSerializable
{
    private static UpdateProfileFormat $CSV;
    private static UpdateProfileFormat $XML;
    private static UpdateProfileFormat $JSON;
    private static UpdateProfileFormat $XLSX;
    private static UpdateProfileFormat $BMECAT;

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

    public static function CSV(): UpdateProfileFormat
    {
        if (!isset(self::$CSV)) {
            self::$CSV = new UpdateProfileFormat('csv');
        }
        return self::$CSV;
    }
    public static function XML(): UpdateProfileFormat
    {
        if (!isset(self::$XML)) {
            self::$XML = new UpdateProfileFormat('xml');
        }
        return self::$XML;
    }
    public static function JSON(): UpdateProfileFormat
    {
        if (!isset(self::$JSON)) {
            self::$JSON = new UpdateProfileFormat('json');
        }
        return self::$JSON;
    }
    public static function XLSX(): UpdateProfileFormat
    {
        if (!isset(self::$XLSX)) {
            self::$XLSX = new UpdateProfileFormat('xlsx');
        }
        return self::$XLSX;
    }
    public static function BMECAT(): UpdateProfileFormat
    {
        if (!isset(self::$BMECAT)) {
            self::$BMECAT = new UpdateProfileFormat('bmecat');
        }
        return self::$BMECAT;
    }
}
