<?php

namespace Revenexx\Enums;

use JsonSerializable;

class TemplateUpdatePatchWhatsappCategory implements JsonSerializable
{
    private static TemplateUpdatePatchWhatsappCategory $MARKETING;
    private static TemplateUpdatePatchWhatsappCategory $UTILITY;
    private static TemplateUpdatePatchWhatsappCategory $AUTHENTICATION;
    private static TemplateUpdatePatchWhatsappCategory $SERVICE;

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

    public static function MARKETING(): TemplateUpdatePatchWhatsappCategory
    {
        if (!isset(self::$MARKETING)) {
            self::$MARKETING = new TemplateUpdatePatchWhatsappCategory('marketing');
        }
        return self::$MARKETING;
    }
    public static function UTILITY(): TemplateUpdatePatchWhatsappCategory
    {
        if (!isset(self::$UTILITY)) {
            self::$UTILITY = new TemplateUpdatePatchWhatsappCategory('utility');
        }
        return self::$UTILITY;
    }
    public static function AUTHENTICATION(): TemplateUpdatePatchWhatsappCategory
    {
        if (!isset(self::$AUTHENTICATION)) {
            self::$AUTHENTICATION = new TemplateUpdatePatchWhatsappCategory('authentication');
        }
        return self::$AUTHENTICATION;
    }
    public static function SERVICE(): TemplateUpdatePatchWhatsappCategory
    {
        if (!isset(self::$SERVICE)) {
            self::$SERVICE = new TemplateUpdatePatchWhatsappCategory('service');
        }
        return self::$SERVICE;
    }
}
