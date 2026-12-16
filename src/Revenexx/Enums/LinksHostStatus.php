<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LinksHostStatus implements JsonSerializable
{
    private static LinksHostStatus $ACTIVE;
    private static LinksHostStatus $PENDING;
    private static LinksHostStatus $DISABLED;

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

    public static function ACTIVE(): LinksHostStatus
    {
        if (!isset(self::$ACTIVE)) {
            self::$ACTIVE = new LinksHostStatus('active');
        }
        return self::$ACTIVE;
    }
    public static function PENDING(): LinksHostStatus
    {
        if (!isset(self::$PENDING)) {
            self::$PENDING = new LinksHostStatus('pending');
        }
        return self::$PENDING;
    }
    public static function DISABLED(): LinksHostStatus
    {
        if (!isset(self::$DISABLED)) {
            self::$DISABLED = new LinksHostStatus('disabled');
        }
        return self::$DISABLED;
    }
}
