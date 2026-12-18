<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AssetResourceStatus implements JsonSerializable
{
    private static AssetResourceStatus $UPLOADING;
    private static AssetResourceStatus $PENDINGSCAN;
    private static AssetResourceStatus $PENDINGPROCESSING;
    private static AssetResourceStatus $AVAILABLE;
    private static AssetResourceStatus $QUARANTINED;
    private static AssetResourceStatus $PROCESSINGFAILED;
    private static AssetResourceStatus $SOFTDELETED;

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

    public static function UPLOADING(): AssetResourceStatus
    {
        if (!isset(self::$UPLOADING)) {
            self::$UPLOADING = new AssetResourceStatus('uploading');
        }
        return self::$UPLOADING;
    }
    public static function PENDINGSCAN(): AssetResourceStatus
    {
        if (!isset(self::$PENDINGSCAN)) {
            self::$PENDINGSCAN = new AssetResourceStatus('pending_scan');
        }
        return self::$PENDINGSCAN;
    }
    public static function PENDINGPROCESSING(): AssetResourceStatus
    {
        if (!isset(self::$PENDINGPROCESSING)) {
            self::$PENDINGPROCESSING = new AssetResourceStatus('pending_processing');
        }
        return self::$PENDINGPROCESSING;
    }
    public static function AVAILABLE(): AssetResourceStatus
    {
        if (!isset(self::$AVAILABLE)) {
            self::$AVAILABLE = new AssetResourceStatus('available');
        }
        return self::$AVAILABLE;
    }
    public static function QUARANTINED(): AssetResourceStatus
    {
        if (!isset(self::$QUARANTINED)) {
            self::$QUARANTINED = new AssetResourceStatus('quarantined');
        }
        return self::$QUARANTINED;
    }
    public static function PROCESSINGFAILED(): AssetResourceStatus
    {
        if (!isset(self::$PROCESSINGFAILED)) {
            self::$PROCESSINGFAILED = new AssetResourceStatus('processing_failed');
        }
        return self::$PROCESSINGFAILED;
    }
    public static function SOFTDELETED(): AssetResourceStatus
    {
        if (!isset(self::$SOFTDELETED)) {
            self::$SOFTDELETED = new AssetResourceStatus('soft_deleted');
        }
        return self::$SOFTDELETED;
    }
}
