<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ReviewFormState implements JsonSerializable
{
    private static ReviewFormState $ISSUED;
    private static ReviewFormState $USED;
    private static ReviewFormState $EXPIRED;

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

    public static function ISSUED(): ReviewFormState
    {
        if (!isset(self::$ISSUED)) {
            self::$ISSUED = new ReviewFormState('issued');
        }
        return self::$ISSUED;
    }
    public static function USED(): ReviewFormState
    {
        if (!isset(self::$USED)) {
            self::$USED = new ReviewFormState('used');
        }
        return self::$USED;
    }
    public static function EXPIRED(): ReviewFormState
    {
        if (!isset(self::$EXPIRED)) {
            self::$EXPIRED = new ReviewFormState('expired');
        }
        return self::$EXPIRED;
    }
}
