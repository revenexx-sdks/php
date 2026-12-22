<?php

namespace Revenexx\Enums;

use JsonSerializable;

class TemplateUpdatePatchMessageClass implements JsonSerializable
{
    private static TemplateUpdatePatchMessageClass $TRANSACTIONAL;
    private static TemplateUpdatePatchMessageClass $MARKETING;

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

    public static function TRANSACTIONAL(): TemplateUpdatePatchMessageClass
    {
        if (!isset(self::$TRANSACTIONAL)) {
            self::$TRANSACTIONAL = new TemplateUpdatePatchMessageClass('transactional');
        }
        return self::$TRANSACTIONAL;
    }
    public static function MARKETING(): TemplateUpdatePatchMessageClass
    {
        if (!isset(self::$MARKETING)) {
            self::$MARKETING = new TemplateUpdatePatchMessageClass('marketing');
        }
        return self::$MARKETING;
    }
}
