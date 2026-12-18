<?php

namespace Revenexx\Enums;

use JsonSerializable;

class UploadResourceStatus implements JsonSerializable
{
    private static UploadResourceStatus $OPEN;
    private static UploadResourceStatus $SCANNING;
    private static UploadResourceStatus $COMPLETED;
    private static UploadResourceStatus $INFECTED;
    private static UploadResourceStatus $FAILED;
    private static UploadResourceStatus $ABORTED;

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

    public static function OPEN(): UploadResourceStatus
    {
        if (!isset(self::$OPEN)) {
            self::$OPEN = new UploadResourceStatus('open');
        }
        return self::$OPEN;
    }
    public static function SCANNING(): UploadResourceStatus
    {
        if (!isset(self::$SCANNING)) {
            self::$SCANNING = new UploadResourceStatus('scanning');
        }
        return self::$SCANNING;
    }
    public static function COMPLETED(): UploadResourceStatus
    {
        if (!isset(self::$COMPLETED)) {
            self::$COMPLETED = new UploadResourceStatus('completed');
        }
        return self::$COMPLETED;
    }
    public static function INFECTED(): UploadResourceStatus
    {
        if (!isset(self::$INFECTED)) {
            self::$INFECTED = new UploadResourceStatus('infected');
        }
        return self::$INFECTED;
    }
    public static function FAILED(): UploadResourceStatus
    {
        if (!isset(self::$FAILED)) {
            self::$FAILED = new UploadResourceStatus('failed');
        }
        return self::$FAILED;
    }
    public static function ABORTED(): UploadResourceStatus
    {
        if (!isset(self::$ABORTED)) {
            self::$ABORTED = new UploadResourceStatus('aborted');
        }
        return self::$ABORTED;
    }
}
