<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ReviewSubmitResultRequestState implements JsonSerializable
{
    private static ReviewSubmitResultRequestState $ISSUED;
    private static ReviewSubmitResultRequestState $USED;
    private static ReviewSubmitResultRequestState $EXPIRED;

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

    public static function ISSUED(): ReviewSubmitResultRequestState
    {
        if (!isset(self::$ISSUED)) {
            self::$ISSUED = new ReviewSubmitResultRequestState('issued');
        }
        return self::$ISSUED;
    }
    public static function USED(): ReviewSubmitResultRequestState
    {
        if (!isset(self::$USED)) {
            self::$USED = new ReviewSubmitResultRequestState('used');
        }
        return self::$USED;
    }
    public static function EXPIRED(): ReviewSubmitResultRequestState
    {
        if (!isset(self::$EXPIRED)) {
            self::$EXPIRED = new ReviewSubmitResultRequestState('expired');
        }
        return self::$EXPIRED;
    }
}
