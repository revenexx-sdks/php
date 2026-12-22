<?php

namespace Revenexx\Enums;

use JsonSerializable;

class IntegrationsListNodesFields implements JsonSerializable
{
    private static IntegrationsListNodesFields $SUMMARY;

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

    public static function SUMMARY(): IntegrationsListNodesFields
    {
        if (!isset(self::$SUMMARY)) {
            self::$SUMMARY = new IntegrationsListNodesFields('summary');
        }
        return self::$SUMMARY;
    }
}
