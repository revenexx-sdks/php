<?php

namespace Revenexx\Enums;

use JsonSerializable;

class StandardLicenceModel implements JsonSerializable
{
    private static StandardLicenceModel $PLATFORM;
    private static StandardLicenceModel $LICENSED;
    private static StandardLicenceModel $OWN;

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

    public static function PLATFORM(): StandardLicenceModel
    {
        if (!isset(self::$PLATFORM)) {
            self::$PLATFORM = new StandardLicenceModel('platform');
        }
        return self::$PLATFORM;
    }
    public static function LICENSED(): StandardLicenceModel
    {
        if (!isset(self::$LICENSED)) {
            self::$LICENSED = new StandardLicenceModel('licensed');
        }
        return self::$LICENSED;
    }
    public static function OWN(): StandardLicenceModel
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new StandardLicenceModel('own');
        }
        return self::$OWN;
    }
}
