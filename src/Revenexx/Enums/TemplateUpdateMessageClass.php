<?php

namespace Revenexx\Enums;

use JsonSerializable;

class TemplateUpdateMessageClass implements JsonSerializable
{
    private static TemplateUpdateMessageClass $TRANSACTIONAL;
    private static TemplateUpdateMessageClass $MARKETING;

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

    public static function TRANSACTIONAL(): TemplateUpdateMessageClass
    {
        if (!isset(self::$TRANSACTIONAL)) {
            self::$TRANSACTIONAL = new TemplateUpdateMessageClass('transactional');
        }
        return self::$TRANSACTIONAL;
    }
    public static function MARKETING(): TemplateUpdateMessageClass
    {
        if (!isset(self::$MARKETING)) {
            self::$MARKETING = new TemplateUpdateMessageClass('marketing');
        }
        return self::$MARKETING;
    }
}
