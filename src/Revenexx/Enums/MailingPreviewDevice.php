<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MailingPreviewDevice implements JsonSerializable
{
    private static MailingPreviewDevice $DESKTOP;
    private static MailingPreviewDevice $MOBILE;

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

    public static function DESKTOP(): MailingPreviewDevice
    {
        if (!isset(self::$DESKTOP)) {
            self::$DESKTOP = new MailingPreviewDevice('desktop');
        }
        return self::$DESKTOP;
    }
    public static function MOBILE(): MailingPreviewDevice
    {
        if (!isset(self::$MOBILE)) {
            self::$MOBILE = new MailingPreviewDevice('mobile');
        }
        return self::$MOBILE;
    }
}
