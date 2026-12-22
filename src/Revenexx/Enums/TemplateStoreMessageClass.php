<?php

namespace Revenexx\Enums;

use JsonSerializable;

class TemplateStoreMessageClass implements JsonSerializable
{
    private static TemplateStoreMessageClass $TRANSACTIONAL;
    private static TemplateStoreMessageClass $MARKETING;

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

    public static function TRANSACTIONAL(): TemplateStoreMessageClass
    {
        if (!isset(self::$TRANSACTIONAL)) {
            self::$TRANSACTIONAL = new TemplateStoreMessageClass('transactional');
        }
        return self::$TRANSACTIONAL;
    }
    public static function MARKETING(): TemplateStoreMessageClass
    {
        if (!isset(self::$MARKETING)) {
            self::$MARKETING = new TemplateStoreMessageClass('marketing');
        }
        return self::$MARKETING;
    }
}
