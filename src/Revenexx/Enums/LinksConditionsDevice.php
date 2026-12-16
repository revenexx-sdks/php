<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LinksConditionsDevice implements JsonSerializable
{
    private static LinksConditionsDevice $MOBILE;
    private static LinksConditionsDevice $TABLET;
    private static LinksConditionsDevice $DESKTOP;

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

    public static function MOBILE(): LinksConditionsDevice
    {
        if (!isset(self::$MOBILE)) {
            self::$MOBILE = new LinksConditionsDevice('mobile');
        }
        return self::$MOBILE;
    }
    public static function TABLET(): LinksConditionsDevice
    {
        if (!isset(self::$TABLET)) {
            self::$TABLET = new LinksConditionsDevice('tablet');
        }
        return self::$TABLET;
    }
    public static function DESKTOP(): LinksConditionsDevice
    {
        if (!isset(self::$DESKTOP)) {
            self::$DESKTOP = new LinksConditionsDevice('desktop');
        }
        return self::$DESKTOP;
    }
}
