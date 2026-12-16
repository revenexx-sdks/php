<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CreateProfileDirection implements JsonSerializable
{
    private static CreateProfileDirection $IMPORT;
    private static CreateProfileDirection $EXPORT;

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

    public static function IMPORT(): CreateProfileDirection
    {
        if (!isset(self::$IMPORT)) {
            self::$IMPORT = new CreateProfileDirection('import');
        }
        return self::$IMPORT;
    }
    public static function EXPORT(): CreateProfileDirection
    {
        if (!isset(self::$EXPORT)) {
            self::$EXPORT = new CreateProfileDirection('export');
        }
        return self::$EXPORT;
    }
}
