<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SitesCreateFramework implements JsonSerializable
{
    private static SitesCreateFramework $ANALOG;
    private static SitesCreateFramework $ANGULAR;
    private static SitesCreateFramework $NEXTJS;
    private static SitesCreateFramework $REACT;
    private static SitesCreateFramework $NUXT;
    private static SitesCreateFramework $VUE;
    private static SitesCreateFramework $SVELTEKIT;
    private static SitesCreateFramework $ASTRO;
    private static SitesCreateFramework $TANSTACKSTART;
    private static SitesCreateFramework $REMIX;
    private static SitesCreateFramework $LYNX;
    private static SitesCreateFramework $FLUTTER;
    private static SitesCreateFramework $REACTNATIVE;
    private static SitesCreateFramework $VITE;
    private static SitesCreateFramework $OTHER;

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

    public static function ANALOG(): SitesCreateFramework
    {
        if (!isset(self::$ANALOG)) {
            self::$ANALOG = new SitesCreateFramework('analog');
        }
        return self::$ANALOG;
    }
    public static function ANGULAR(): SitesCreateFramework
    {
        if (!isset(self::$ANGULAR)) {
            self::$ANGULAR = new SitesCreateFramework('angular');
        }
        return self::$ANGULAR;
    }
    public static function NEXTJS(): SitesCreateFramework
    {
        if (!isset(self::$NEXTJS)) {
            self::$NEXTJS = new SitesCreateFramework('nextjs');
        }
        return self::$NEXTJS;
    }
    public static function REACT(): SitesCreateFramework
    {
        if (!isset(self::$REACT)) {
            self::$REACT = new SitesCreateFramework('react');
        }
        return self::$REACT;
    }
    public static function NUXT(): SitesCreateFramework
    {
        if (!isset(self::$NUXT)) {
            self::$NUXT = new SitesCreateFramework('nuxt');
        }
        return self::$NUXT;
    }
    public static function VUE(): SitesCreateFramework
    {
        if (!isset(self::$VUE)) {
            self::$VUE = new SitesCreateFramework('vue');
        }
        return self::$VUE;
    }
    public static function SVELTEKIT(): SitesCreateFramework
    {
        if (!isset(self::$SVELTEKIT)) {
            self::$SVELTEKIT = new SitesCreateFramework('sveltekit');
        }
        return self::$SVELTEKIT;
    }
    public static function ASTRO(): SitesCreateFramework
    {
        if (!isset(self::$ASTRO)) {
            self::$ASTRO = new SitesCreateFramework('astro');
        }
        return self::$ASTRO;
    }
    public static function TANSTACKSTART(): SitesCreateFramework
    {
        if (!isset(self::$TANSTACKSTART)) {
            self::$TANSTACKSTART = new SitesCreateFramework('tanstack-start');
        }
        return self::$TANSTACKSTART;
    }
    public static function REMIX(): SitesCreateFramework
    {
        if (!isset(self::$REMIX)) {
            self::$REMIX = new SitesCreateFramework('remix');
        }
        return self::$REMIX;
    }
    public static function LYNX(): SitesCreateFramework
    {
        if (!isset(self::$LYNX)) {
            self::$LYNX = new SitesCreateFramework('lynx');
        }
        return self::$LYNX;
    }
    public static function FLUTTER(): SitesCreateFramework
    {
        if (!isset(self::$FLUTTER)) {
            self::$FLUTTER = new SitesCreateFramework('flutter');
        }
        return self::$FLUTTER;
    }
    public static function REACTNATIVE(): SitesCreateFramework
    {
        if (!isset(self::$REACTNATIVE)) {
            self::$REACTNATIVE = new SitesCreateFramework('react-native');
        }
        return self::$REACTNATIVE;
    }
    public static function VITE(): SitesCreateFramework
    {
        if (!isset(self::$VITE)) {
            self::$VITE = new SitesCreateFramework('vite');
        }
        return self::$VITE;
    }
    public static function OTHER(): SitesCreateFramework
    {
        if (!isset(self::$OTHER)) {
            self::$OTHER = new SitesCreateFramework('other');
        }
        return self::$OTHER;
    }
}
