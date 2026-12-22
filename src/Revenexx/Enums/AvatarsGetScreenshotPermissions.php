<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AvatarsGetScreenshotPermissions implements JsonSerializable
{
    private static AvatarsGetScreenshotPermissions $GEOLOCATION;
    private static AvatarsGetScreenshotPermissions $CAMERA;
    private static AvatarsGetScreenshotPermissions $MICROPHONE;
    private static AvatarsGetScreenshotPermissions $NOTIFICATIONS;
    private static AvatarsGetScreenshotPermissions $MIDI;
    private static AvatarsGetScreenshotPermissions $PUSH;
    private static AvatarsGetScreenshotPermissions $CLIPBOARDREAD;
    private static AvatarsGetScreenshotPermissions $CLIPBOARDWRITE;
    private static AvatarsGetScreenshotPermissions $PAYMENTHANDLER;
    private static AvatarsGetScreenshotPermissions $USB;
    private static AvatarsGetScreenshotPermissions $BLUETOOTH;
    private static AvatarsGetScreenshotPermissions $ACCELEROMETER;
    private static AvatarsGetScreenshotPermissions $GYROSCOPE;
    private static AvatarsGetScreenshotPermissions $MAGNETOMETER;
    private static AvatarsGetScreenshotPermissions $AMBIENTLIGHTSENSOR;
    private static AvatarsGetScreenshotPermissions $BACKGROUNDSYNC;
    private static AvatarsGetScreenshotPermissions $PERSISTENTSTORAGE;
    private static AvatarsGetScreenshotPermissions $SCREENWAKELOCK;
    private static AvatarsGetScreenshotPermissions $WEBSHARE;
    private static AvatarsGetScreenshotPermissions $XRSPATIALTRACKING;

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

    public static function GEOLOCATION(): AvatarsGetScreenshotPermissions
    {
        if (!isset(self::$GEOLOCATION)) {
            self::$GEOLOCATION = new AvatarsGetScreenshotPermissions('geolocation');
        }
        return self::$GEOLOCATION;
    }
    public static function CAMERA(): AvatarsGetScreenshotPermissions
    {
        if (!isset(self::$CAMERA)) {
            self::$CAMERA = new AvatarsGetScreenshotPermissions('camera');
        }
        return self::$CAMERA;
    }
    public static function MICROPHONE(): AvatarsGetScreenshotPermissions
    {
        if (!isset(self::$MICROPHONE)) {
            self::$MICROPHONE = new AvatarsGetScreenshotPermissions('microphone');
        }
        return self::$MICROPHONE;
    }
    public static function NOTIFICATIONS(): AvatarsGetScreenshotPermissions
    {
        if (!isset(self::$NOTIFICATIONS)) {
            self::$NOTIFICATIONS = new AvatarsGetScreenshotPermissions('notifications');
        }
        return self::$NOTIFICATIONS;
    }
    public static function MIDI(): AvatarsGetScreenshotPermissions
    {
        if (!isset(self::$MIDI)) {
            self::$MIDI = new AvatarsGetScreenshotPermissions('midi');
        }
        return self::$MIDI;
    }
    public static function PUSH(): AvatarsGetScreenshotPermissions
    {
        if (!isset(self::$PUSH)) {
            self::$PUSH = new AvatarsGetScreenshotPermissions('push');
        }
        return self::$PUSH;
    }
    public static function CLIPBOARDREAD(): AvatarsGetScreenshotPermissions
    {
        if (!isset(self::$CLIPBOARDREAD)) {
            self::$CLIPBOARDREAD = new AvatarsGetScreenshotPermissions('clipboard-read');
        }
        return self::$CLIPBOARDREAD;
    }
    public static function CLIPBOARDWRITE(): AvatarsGetScreenshotPermissions
    {
        if (!isset(self::$CLIPBOARDWRITE)) {
            self::$CLIPBOARDWRITE = new AvatarsGetScreenshotPermissions('clipboard-write');
        }
        return self::$CLIPBOARDWRITE;
    }
    public static function PAYMENTHANDLER(): AvatarsGetScreenshotPermissions
    {
        if (!isset(self::$PAYMENTHANDLER)) {
            self::$PAYMENTHANDLER = new AvatarsGetScreenshotPermissions('payment-handler');
        }
        return self::$PAYMENTHANDLER;
    }
    public static function USB(): AvatarsGetScreenshotPermissions
    {
        if (!isset(self::$USB)) {
            self::$USB = new AvatarsGetScreenshotPermissions('usb');
        }
        return self::$USB;
    }
    public static function BLUETOOTH(): AvatarsGetScreenshotPermissions
    {
        if (!isset(self::$BLUETOOTH)) {
            self::$BLUETOOTH = new AvatarsGetScreenshotPermissions('bluetooth');
        }
        return self::$BLUETOOTH;
    }
    public static function ACCELEROMETER(): AvatarsGetScreenshotPermissions
    {
        if (!isset(self::$ACCELEROMETER)) {
            self::$ACCELEROMETER = new AvatarsGetScreenshotPermissions('accelerometer');
        }
        return self::$ACCELEROMETER;
    }
    public static function GYROSCOPE(): AvatarsGetScreenshotPermissions
    {
        if (!isset(self::$GYROSCOPE)) {
            self::$GYROSCOPE = new AvatarsGetScreenshotPermissions('gyroscope');
        }
        return self::$GYROSCOPE;
    }
    public static function MAGNETOMETER(): AvatarsGetScreenshotPermissions
    {
        if (!isset(self::$MAGNETOMETER)) {
            self::$MAGNETOMETER = new AvatarsGetScreenshotPermissions('magnetometer');
        }
        return self::$MAGNETOMETER;
    }
    public static function AMBIENTLIGHTSENSOR(): AvatarsGetScreenshotPermissions
    {
        if (!isset(self::$AMBIENTLIGHTSENSOR)) {
            self::$AMBIENTLIGHTSENSOR = new AvatarsGetScreenshotPermissions('ambient-light-sensor');
        }
        return self::$AMBIENTLIGHTSENSOR;
    }
    public static function BACKGROUNDSYNC(): AvatarsGetScreenshotPermissions
    {
        if (!isset(self::$BACKGROUNDSYNC)) {
            self::$BACKGROUNDSYNC = new AvatarsGetScreenshotPermissions('background-sync');
        }
        return self::$BACKGROUNDSYNC;
    }
    public static function PERSISTENTSTORAGE(): AvatarsGetScreenshotPermissions
    {
        if (!isset(self::$PERSISTENTSTORAGE)) {
            self::$PERSISTENTSTORAGE = new AvatarsGetScreenshotPermissions('persistent-storage');
        }
        return self::$PERSISTENTSTORAGE;
    }
    public static function SCREENWAKELOCK(): AvatarsGetScreenshotPermissions
    {
        if (!isset(self::$SCREENWAKELOCK)) {
            self::$SCREENWAKELOCK = new AvatarsGetScreenshotPermissions('screen-wake-lock');
        }
        return self::$SCREENWAKELOCK;
    }
    public static function WEBSHARE(): AvatarsGetScreenshotPermissions
    {
        if (!isset(self::$WEBSHARE)) {
            self::$WEBSHARE = new AvatarsGetScreenshotPermissions('web-share');
        }
        return self::$WEBSHARE;
    }
    public static function XRSPATIALTRACKING(): AvatarsGetScreenshotPermissions
    {
        if (!isset(self::$XRSPATIALTRACKING)) {
            self::$XRSPATIALTRACKING = new AvatarsGetScreenshotPermissions('xr-spatial-tracking');
        }
        return self::$XRSPATIALTRACKING;
    }
}
