<?php

namespace Revenexx\Enums;

use JsonSerializable;

class TemplateUpdateWhatsappCategory implements JsonSerializable
{
    private static TemplateUpdateWhatsappCategory $MARKETING;
    private static TemplateUpdateWhatsappCategory $UTILITY;
    private static TemplateUpdateWhatsappCategory $AUTHENTICATION;
    private static TemplateUpdateWhatsappCategory $SERVICE;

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

    public static function MARKETING(): TemplateUpdateWhatsappCategory
    {
        if (!isset(self::$MARKETING)) {
            self::$MARKETING = new TemplateUpdateWhatsappCategory('marketing');
        }
        return self::$MARKETING;
    }
    public static function UTILITY(): TemplateUpdateWhatsappCategory
    {
        if (!isset(self::$UTILITY)) {
            self::$UTILITY = new TemplateUpdateWhatsappCategory('utility');
        }
        return self::$UTILITY;
    }
    public static function AUTHENTICATION(): TemplateUpdateWhatsappCategory
    {
        if (!isset(self::$AUTHENTICATION)) {
            self::$AUTHENTICATION = new TemplateUpdateWhatsappCategory('authentication');
        }
        return self::$AUTHENTICATION;
    }
    public static function SERVICE(): TemplateUpdateWhatsappCategory
    {
        if (!isset(self::$SERVICE)) {
            self::$SERVICE = new TemplateUpdateWhatsappCategory('service');
        }
        return self::$SERVICE;
    }
}
