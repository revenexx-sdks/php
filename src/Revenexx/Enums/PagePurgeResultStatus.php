<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PagePurgeResultStatus implements JsonSerializable
{
    private static PagePurgeResultStatus $DELETED;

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

    public static function DELETED(): PagePurgeResultStatus
    {
        if (!isset(self::$DELETED)) {
            self::$DELETED = new PagePurgeResultStatus('deleted');
        }
        return self::$DELETED;
    }
}
