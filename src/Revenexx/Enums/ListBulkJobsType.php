<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ListBulkJobsType implements JsonSerializable
{
    private static ListBulkJobsType $IMPORT;
    private static ListBulkJobsType $EXPORT;
    private static ListBulkJobsType $ABSWAP;
    private static ListBulkJobsType $TENANTCOPY;
    private static ListBulkJobsType $SAMPLE;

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

    public static function IMPORT(): ListBulkJobsType
    {
        if (!isset(self::$IMPORT)) {
            self::$IMPORT = new ListBulkJobsType('import');
        }
        return self::$IMPORT;
    }
    public static function EXPORT(): ListBulkJobsType
    {
        if (!isset(self::$EXPORT)) {
            self::$EXPORT = new ListBulkJobsType('export');
        }
        return self::$EXPORT;
    }
    public static function ABSWAP(): ListBulkJobsType
    {
        if (!isset(self::$ABSWAP)) {
            self::$ABSWAP = new ListBulkJobsType('ab_swap');
        }
        return self::$ABSWAP;
    }
    public static function TENANTCOPY(): ListBulkJobsType
    {
        if (!isset(self::$TENANTCOPY)) {
            self::$TENANTCOPY = new ListBulkJobsType('tenant_copy');
        }
        return self::$TENANTCOPY;
    }
    public static function SAMPLE(): ListBulkJobsType
    {
        if (!isset(self::$SAMPLE)) {
            self::$SAMPLE = new ListBulkJobsType('sample');
        }
        return self::$SAMPLE;
    }
}
