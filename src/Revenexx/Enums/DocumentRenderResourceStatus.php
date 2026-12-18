<?php

namespace Revenexx\Enums;

use JsonSerializable;

class DocumentRenderResourceStatus implements JsonSerializable
{
    private static DocumentRenderResourceStatus $RENDERING;
    private static DocumentRenderResourceStatus $READY;
    private static DocumentRenderResourceStatus $FAILED;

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

    public static function RENDERING(): DocumentRenderResourceStatus
    {
        if (!isset(self::$RENDERING)) {
            self::$RENDERING = new DocumentRenderResourceStatus('rendering');
        }
        return self::$RENDERING;
    }
    public static function READY(): DocumentRenderResourceStatus
    {
        if (!isset(self::$READY)) {
            self::$READY = new DocumentRenderResourceStatus('ready');
        }
        return self::$READY;
    }
    public static function FAILED(): DocumentRenderResourceStatus
    {
        if (!isset(self::$FAILED)) {
            self::$FAILED = new DocumentRenderResourceStatus('failed');
        }
        return self::$FAILED;
    }
}
