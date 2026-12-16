<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ConditionValidateRequestKind implements JsonSerializable
{
    private static ConditionValidateRequestKind $GROUP;
    private static ConditionValidateRequestKind $QUESTION;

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

    public static function GROUP(): ConditionValidateRequestKind
    {
        if (!isset(self::$GROUP)) {
            self::$GROUP = new ConditionValidateRequestKind('group');
        }
        return self::$GROUP;
    }
    public static function QUESTION(): ConditionValidateRequestKind
    {
        if (!isset(self::$QUESTION)) {
            self::$QUESTION = new ConditionValidateRequestKind('question');
        }
        return self::$QUESTION;
    }
}
