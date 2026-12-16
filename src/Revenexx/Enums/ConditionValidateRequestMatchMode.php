<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ConditionValidateRequestMatchMode implements JsonSerializable
{
    private static ConditionValidateRequestMatchMode $ALL;
    private static ConditionValidateRequestMatchMode $ANY;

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

    public static function ALL(): ConditionValidateRequestMatchMode
    {
        if (!isset(self::$ALL)) {
            self::$ALL = new ConditionValidateRequestMatchMode('all');
        }
        return self::$ALL;
    }
    public static function ANY(): ConditionValidateRequestMatchMode
    {
        if (!isset(self::$ANY)) {
            self::$ANY = new ConditionValidateRequestMatchMode('any');
        }
        return self::$ANY;
    }
}
