<?php

namespace Revenexx\Enums;

use JsonSerializable;

class StandardAccess implements JsonSerializable
{
    private static StandardAccess $FREE;
    private static StandardAccess $OWN;
    private static StandardAccess $LICENCENEEDED;
    private static StandardAccess $REQUESTED;
    private static StandardAccess $GRANTED;
    private static StandardAccess $EXPIRED;
    private static StandardAccess $REJECTED;
    private static StandardAccess $REVOKED;
    private static StandardAccess $WITHDRAWN;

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

    public static function FREE(): StandardAccess
    {
        if (!isset(self::$FREE)) {
            self::$FREE = new StandardAccess('free');
        }
        return self::$FREE;
    }
    public static function OWN(): StandardAccess
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new StandardAccess('own');
        }
        return self::$OWN;
    }
    public static function LICENCENEEDED(): StandardAccess
    {
        if (!isset(self::$LICENCENEEDED)) {
            self::$LICENCENEEDED = new StandardAccess('licence_needed');
        }
        return self::$LICENCENEEDED;
    }
    public static function REQUESTED(): StandardAccess
    {
        if (!isset(self::$REQUESTED)) {
            self::$REQUESTED = new StandardAccess('requested');
        }
        return self::$REQUESTED;
    }
    public static function GRANTED(): StandardAccess
    {
        if (!isset(self::$GRANTED)) {
            self::$GRANTED = new StandardAccess('granted');
        }
        return self::$GRANTED;
    }
    public static function EXPIRED(): StandardAccess
    {
        if (!isset(self::$EXPIRED)) {
            self::$EXPIRED = new StandardAccess('expired');
        }
        return self::$EXPIRED;
    }
    public static function REJECTED(): StandardAccess
    {
        if (!isset(self::$REJECTED)) {
            self::$REJECTED = new StandardAccess('rejected');
        }
        return self::$REJECTED;
    }
    public static function REVOKED(): StandardAccess
    {
        if (!isset(self::$REVOKED)) {
            self::$REVOKED = new StandardAccess('revoked');
        }
        return self::$REVOKED;
    }
    public static function WITHDRAWN(): StandardAccess
    {
        if (!isset(self::$WITHDRAWN)) {
            self::$WITHDRAWN = new StandardAccess('withdrawn');
        }
        return self::$WITHDRAWN;
    }
}
