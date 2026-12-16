<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ListBulkJobsStatus implements JsonSerializable
{
    private static ListBulkJobsStatus $PENDING;
    private static ListBulkJobsStatus $RUNNING;
    private static ListBulkJobsStatus $COMPLETED;
    private static ListBulkJobsStatus $FAILED;
    private static ListBulkJobsStatus $PARTIAL;
    private static ListBulkJobsStatus $CANCELED;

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

    public static function PENDING(): ListBulkJobsStatus
    {
        if (!isset(self::$PENDING)) {
            self::$PENDING = new ListBulkJobsStatus('pending');
        }
        return self::$PENDING;
    }
    public static function RUNNING(): ListBulkJobsStatus
    {
        if (!isset(self::$RUNNING)) {
            self::$RUNNING = new ListBulkJobsStatus('running');
        }
        return self::$RUNNING;
    }
    public static function COMPLETED(): ListBulkJobsStatus
    {
        if (!isset(self::$COMPLETED)) {
            self::$COMPLETED = new ListBulkJobsStatus('completed');
        }
        return self::$COMPLETED;
    }
    public static function FAILED(): ListBulkJobsStatus
    {
        if (!isset(self::$FAILED)) {
            self::$FAILED = new ListBulkJobsStatus('failed');
        }
        return self::$FAILED;
    }
    public static function PARTIAL(): ListBulkJobsStatus
    {
        if (!isset(self::$PARTIAL)) {
            self::$PARTIAL = new ListBulkJobsStatus('partial');
        }
        return self::$PARTIAL;
    }
    public static function CANCELED(): ListBulkJobsStatus
    {
        if (!isset(self::$CANCELED)) {
            self::$CANCELED = new ListBulkJobsStatus('canceled');
        }
        return self::$CANCELED;
    }
}
