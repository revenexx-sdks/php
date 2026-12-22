<?php

namespace Revenexx\Enums;

use JsonSerializable;

class UpdateProfileDirection implements JsonSerializable
{
    private static UpdateProfileDirection $IMPORT;
    private static UpdateProfileDirection $EXPORT;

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

    public static function IMPORT(): UpdateProfileDirection
    {
        if (!isset(self::$IMPORT)) {
            self::$IMPORT = new UpdateProfileDirection('import');
        }
        return self::$IMPORT;
    }
    public static function EXPORT(): UpdateProfileDirection
    {
        if (!isset(self::$EXPORT)) {
            self::$EXPORT = new UpdateProfileDirection('export');
        }
        return self::$EXPORT;
    }
}
