<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CreateProfileFormat implements JsonSerializable
{
    private static CreateProfileFormat $CSV;
    private static CreateProfileFormat $XML;
    private static CreateProfileFormat $JSON;
    private static CreateProfileFormat $XLSX;
    private static CreateProfileFormat $BMECAT;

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

    public static function CSV(): CreateProfileFormat
    {
        if (!isset(self::$CSV)) {
            self::$CSV = new CreateProfileFormat('csv');
        }
        return self::$CSV;
    }
    public static function XML(): CreateProfileFormat
    {
        if (!isset(self::$XML)) {
            self::$XML = new CreateProfileFormat('xml');
        }
        return self::$XML;
    }
    public static function JSON(): CreateProfileFormat
    {
        if (!isset(self::$JSON)) {
            self::$JSON = new CreateProfileFormat('json');
        }
        return self::$JSON;
    }
    public static function XLSX(): CreateProfileFormat
    {
        if (!isset(self::$XLSX)) {
            self::$XLSX = new CreateProfileFormat('xlsx');
        }
        return self::$XLSX;
    }
    public static function BMECAT(): CreateProfileFormat
    {
        if (!isset(self::$BMECAT)) {
            self::$BMECAT = new CreateProfileFormat('bmecat');
        }
        return self::$BMECAT;
    }
}
