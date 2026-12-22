<?php

namespace Revenexx\Enums;

use JsonSerializable;

class TemplateStoreWhatsappCategory implements JsonSerializable
{
    private static TemplateStoreWhatsappCategory $MARKETING;
    private static TemplateStoreWhatsappCategory $UTILITY;
    private static TemplateStoreWhatsappCategory $AUTHENTICATION;
    private static TemplateStoreWhatsappCategory $SERVICE;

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

    public static function MARKETING(): TemplateStoreWhatsappCategory
    {
        if (!isset(self::$MARKETING)) {
            self::$MARKETING = new TemplateStoreWhatsappCategory('marketing');
        }
        return self::$MARKETING;
    }
    public static function UTILITY(): TemplateStoreWhatsappCategory
    {
        if (!isset(self::$UTILITY)) {
            self::$UTILITY = new TemplateStoreWhatsappCategory('utility');
        }
        return self::$UTILITY;
    }
    public static function AUTHENTICATION(): TemplateStoreWhatsappCategory
    {
        if (!isset(self::$AUTHENTICATION)) {
            self::$AUTHENTICATION = new TemplateStoreWhatsappCategory('authentication');
        }
        return self::$AUTHENTICATION;
    }
    public static function SERVICE(): TemplateStoreWhatsappCategory
    {
        if (!isset(self::$SERVICE)) {
            self::$SERVICE = new TemplateStoreWhatsappCategory('service');
        }
        return self::$SERVICE;
    }
}
