<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CreateExportFormat implements JsonSerializable
{
    private static CreateExportFormat $CSV;
    private static CreateExportFormat $XML;
    private static CreateExportFormat $JSON;
    private static CreateExportFormat $XLSX;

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

    public static function CSV(): CreateExportFormat
    {
        if (!isset(self::$CSV)) {
            self::$CSV = new CreateExportFormat('csv');
        }
        return self::$CSV;
    }
    public static function XML(): CreateExportFormat
    {
        if (!isset(self::$XML)) {
            self::$XML = new CreateExportFormat('xml');
        }
        return self::$XML;
    }
    public static function JSON(): CreateExportFormat
    {
        if (!isset(self::$JSON)) {
            self::$JSON = new CreateExportFormat('json');
        }
        return self::$JSON;
    }
    public static function XLSX(): CreateExportFormat
    {
        if (!isset(self::$XLSX)) {
            self::$XLSX = new CreateExportFormat('xlsx');
        }
        return self::$XLSX;
    }
}
