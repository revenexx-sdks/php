<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ReviewsCreateSource implements JsonSerializable
{
    private static ReviewsCreateSource $ADMIN;
    private static ReviewsCreateSource $IMPORT;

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

    public static function ADMIN(): ReviewsCreateSource
    {
        if (!isset(self::$ADMIN)) {
            self::$ADMIN = new ReviewsCreateSource('admin');
        }
        return self::$ADMIN;
    }
    public static function IMPORT(): ReviewsCreateSource
    {
        if (!isset(self::$IMPORT)) {
            self::$IMPORT = new ReviewsCreateSource('import');
        }
        return self::$IMPORT;
    }
}
