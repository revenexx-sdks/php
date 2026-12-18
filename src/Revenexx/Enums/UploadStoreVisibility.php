<?php

namespace Revenexx\Enums;

use JsonSerializable;

class UploadStoreVisibility implements JsonSerializable
{
    private static UploadStoreVisibility $PUBLIC;
    private static UploadStoreVisibility $PRIVATE;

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

    public static function PUBLIC(): UploadStoreVisibility
    {
        if (!isset(self::$PUBLIC)) {
            self::$PUBLIC = new UploadStoreVisibility('public');
        }
        return self::$PUBLIC;
    }
    public static function PRIVATE(): UploadStoreVisibility
    {
        if (!isset(self::$PRIVATE)) {
            self::$PRIVATE = new UploadStoreVisibility('private');
        }
        return self::$PRIVATE;
    }
}
