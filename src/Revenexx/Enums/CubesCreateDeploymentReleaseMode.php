<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CubesCreateDeploymentReleaseMode implements JsonSerializable
{
    private static CubesCreateDeploymentReleaseMode $DEPLOY;
    private static CubesCreateDeploymentReleaseMode $PREVIEW;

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

    public static function DEPLOY(): CubesCreateDeploymentReleaseMode
    {
        if (!isset(self::$DEPLOY)) {
            self::$DEPLOY = new CubesCreateDeploymentReleaseMode('deploy');
        }
        return self::$DEPLOY;
    }
    public static function PREVIEW(): CubesCreateDeploymentReleaseMode
    {
        if (!isset(self::$PREVIEW)) {
            self::$PREVIEW = new CubesCreateDeploymentReleaseMode('preview');
        }
        return self::$PREVIEW;
    }
}
