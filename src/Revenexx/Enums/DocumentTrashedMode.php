<?php

namespace Revenexx\Enums;

use JsonSerializable;

class DocumentTrashedMode implements JsonSerializable
{
    private static DocumentTrashedMode $EXCLUDE;
    private static DocumentTrashedMode $ONLY;
    private static DocumentTrashedMode $INCLUDE;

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

    public static function EXCLUDE(): DocumentTrashedMode
    {
        if (!isset(self::$EXCLUDE)) {
            self::$EXCLUDE = new DocumentTrashedMode('exclude');
        }
        return self::$EXCLUDE;
    }
    public static function ONLY(): DocumentTrashedMode
    {
        if (!isset(self::$ONLY)) {
            self::$ONLY = new DocumentTrashedMode('only');
        }
        return self::$ONLY;
    }
    public static function INCLUDE(): DocumentTrashedMode
    {
        if (!isset(self::$INCLUDE)) {
            self::$INCLUDE = new DocumentTrashedMode('include');
        }
        return self::$INCLUDE;
    }
}
