<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AccountCloseResultStatus implements JsonSerializable
{
    private static AccountCloseResultStatus $CLOSED;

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

    public static function CLOSED(): AccountCloseResultStatus
    {
        if (!isset(self::$CLOSED)) {
            self::$CLOSED = new AccountCloseResultStatus('closed');
        }
        return self::$CLOSED;
    }
}
