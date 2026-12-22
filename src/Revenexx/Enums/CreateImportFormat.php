<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CreateImportFormat implements JsonSerializable
{
    private static CreateImportFormat $CSV;
    private static CreateImportFormat $XML;
    private static CreateImportFormat $JSON;
    private static CreateImportFormat $XLSX;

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

    public static function CSV(): CreateImportFormat
    {
        if (!isset(self::$CSV)) {
            self::$CSV = new CreateImportFormat('csv');
        }
        return self::$CSV;
    }
    public static function XML(): CreateImportFormat
    {
        if (!isset(self::$XML)) {
            self::$XML = new CreateImportFormat('xml');
        }
        return self::$XML;
    }
    public static function JSON(): CreateImportFormat
    {
        if (!isset(self::$JSON)) {
            self::$JSON = new CreateImportFormat('json');
        }
        return self::$JSON;
    }
    public static function XLSX(): CreateImportFormat
    {
        if (!isset(self::$XLSX)) {
            self::$XLSX = new CreateImportFormat('xlsx');
        }
        return self::$XLSX;
    }
}
