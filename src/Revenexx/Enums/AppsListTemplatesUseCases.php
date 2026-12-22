<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AppsListTemplatesUseCases implements JsonSerializable
{
    private static AppsListTemplatesUseCases $STARTER;
    private static AppsListTemplatesUseCases $DATABASES;
    private static AppsListTemplatesUseCases $AI;
    private static AppsListTemplatesUseCases $MESSAGING;
    private static AppsListTemplatesUseCases $UTILITIES;
    private static AppsListTemplatesUseCases $DEVTOOLS;
    private static AppsListTemplatesUseCases $AUTH;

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

    public static function STARTER(): AppsListTemplatesUseCases
    {
        if (!isset(self::$STARTER)) {
            self::$STARTER = new AppsListTemplatesUseCases('starter');
        }
        return self::$STARTER;
    }
    public static function DATABASES(): AppsListTemplatesUseCases
    {
        if (!isset(self::$DATABASES)) {
            self::$DATABASES = new AppsListTemplatesUseCases('databases');
        }
        return self::$DATABASES;
    }
    public static function AI(): AppsListTemplatesUseCases
    {
        if (!isset(self::$AI)) {
            self::$AI = new AppsListTemplatesUseCases('ai');
        }
        return self::$AI;
    }
    public static function MESSAGING(): AppsListTemplatesUseCases
    {
        if (!isset(self::$MESSAGING)) {
            self::$MESSAGING = new AppsListTemplatesUseCases('messaging');
        }
        return self::$MESSAGING;
    }
    public static function UTILITIES(): AppsListTemplatesUseCases
    {
        if (!isset(self::$UTILITIES)) {
            self::$UTILITIES = new AppsListTemplatesUseCases('utilities');
        }
        return self::$UTILITIES;
    }
    public static function DEVTOOLS(): AppsListTemplatesUseCases
    {
        if (!isset(self::$DEVTOOLS)) {
            self::$DEVTOOLS = new AppsListTemplatesUseCases('dev-tools');
        }
        return self::$DEVTOOLS;
    }
    public static function AUTH(): AppsListTemplatesUseCases
    {
        if (!isset(self::$AUTH)) {
            self::$AUTH = new AppsListTemplatesUseCases('auth');
        }
        return self::$AUTH;
    }
}
