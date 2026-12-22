<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AppsCreateExecutionMethod implements JsonSerializable
{
    private static AppsCreateExecutionMethod $GET;
    private static AppsCreateExecutionMethod $POST;
    private static AppsCreateExecutionMethod $PUT;
    private static AppsCreateExecutionMethod $PATCH;
    private static AppsCreateExecutionMethod $DELETE;
    private static AppsCreateExecutionMethod $OPTIONS;
    private static AppsCreateExecutionMethod $HEAD;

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

    public static function GET(): AppsCreateExecutionMethod
    {
        if (!isset(self::$GET)) {
            self::$GET = new AppsCreateExecutionMethod('GET');
        }
        return self::$GET;
    }
    public static function POST(): AppsCreateExecutionMethod
    {
        if (!isset(self::$POST)) {
            self::$POST = new AppsCreateExecutionMethod('POST');
        }
        return self::$POST;
    }
    public static function PUT(): AppsCreateExecutionMethod
    {
        if (!isset(self::$PUT)) {
            self::$PUT = new AppsCreateExecutionMethod('PUT');
        }
        return self::$PUT;
    }
    public static function PATCH(): AppsCreateExecutionMethod
    {
        if (!isset(self::$PATCH)) {
            self::$PATCH = new AppsCreateExecutionMethod('PATCH');
        }
        return self::$PATCH;
    }
    public static function DELETE(): AppsCreateExecutionMethod
    {
        if (!isset(self::$DELETE)) {
            self::$DELETE = new AppsCreateExecutionMethod('DELETE');
        }
        return self::$DELETE;
    }
    public static function OPTIONS(): AppsCreateExecutionMethod
    {
        if (!isset(self::$OPTIONS)) {
            self::$OPTIONS = new AppsCreateExecutionMethod('OPTIONS');
        }
        return self::$OPTIONS;
    }
    public static function HEAD(): AppsCreateExecutionMethod
    {
        if (!isset(self::$HEAD)) {
            self::$HEAD = new AppsCreateExecutionMethod('HEAD');
        }
        return self::$HEAD;
    }
}
