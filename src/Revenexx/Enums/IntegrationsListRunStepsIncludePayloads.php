<?php

namespace Revenexx\Enums;

use JsonSerializable;

class IntegrationsListRunStepsIncludePayloads implements JsonSerializable
{
    private static IntegrationsListRunStepsIncludePayloads $TRUE;
    private static IntegrationsListRunStepsIncludePayloads $FALSE;
    private static IntegrationsListRunStepsIncludePayloads $_1;
    private static IntegrationsListRunStepsIncludePayloads $_0;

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

    public static function TRUE(): IntegrationsListRunStepsIncludePayloads
    {
        if (!isset(self::$TRUE)) {
            self::$TRUE = new IntegrationsListRunStepsIncludePayloads('true');
        }
        return self::$TRUE;
    }
    public static function FALSE(): IntegrationsListRunStepsIncludePayloads
    {
        if (!isset(self::$FALSE)) {
            self::$FALSE = new IntegrationsListRunStepsIncludePayloads('false');
        }
        return self::$FALSE;
    }
    public static function _1(): IntegrationsListRunStepsIncludePayloads
    {
        if (!isset(self::$_1)) {
            self::$_1 = new IntegrationsListRunStepsIncludePayloads('1');
        }
        return self::$_1;
    }
    public static function _0(): IntegrationsListRunStepsIncludePayloads
    {
        if (!isset(self::$_0)) {
            self::$_0 = new IntegrationsListRunStepsIncludePayloads('0');
        }
        return self::$_0;
    }
}
