<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SitesGetDeploymentDownloadType implements JsonSerializable
{
    private static SitesGetDeploymentDownloadType $SOURCE;
    private static SitesGetDeploymentDownloadType $OUTPUT;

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

    public static function SOURCE(): SitesGetDeploymentDownloadType
    {
        if (!isset(self::$SOURCE)) {
            self::$SOURCE = new SitesGetDeploymentDownloadType('source');
        }
        return self::$SOURCE;
    }
    public static function OUTPUT(): SitesGetDeploymentDownloadType
    {
        if (!isset(self::$OUTPUT)) {
            self::$OUTPUT = new SitesGetDeploymentDownloadType('output');
        }
        return self::$OUTPUT;
    }
}
