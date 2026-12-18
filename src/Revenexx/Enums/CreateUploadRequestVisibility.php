<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CreateUploadRequestVisibility implements JsonSerializable
{
    private static CreateUploadRequestVisibility $PUBLIC;
    private static CreateUploadRequestVisibility $PRIVATE;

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

    public static function PUBLIC(): CreateUploadRequestVisibility
    {
        if (!isset(self::$PUBLIC)) {
            self::$PUBLIC = new CreateUploadRequestVisibility('public');
        }
        return self::$PUBLIC;
    }
    public static function PRIVATE(): CreateUploadRequestVisibility
    {
        if (!isset(self::$PRIVATE)) {
            self::$PRIVATE = new CreateUploadRequestVisibility('private');
        }
        return self::$PRIVATE;
    }
}
