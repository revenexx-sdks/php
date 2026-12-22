<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PagesDeleted implements JsonSerializable
{
    private static PagesDeleted $ONLY;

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

    public static function ONLY(): PagesDeleted
    {
        if (!isset(self::$ONLY)) {
            self::$ONLY = new PagesDeleted('only');
        }
        return self::$ONLY;
    }
}
