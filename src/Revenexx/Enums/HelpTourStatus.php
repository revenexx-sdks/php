<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpTourStatus implements JsonSerializable
{
    private static HelpTourStatus $DRAFT;
    private static HelpTourStatus $LIVE;
    private static HelpTourStatus $ARCHIVED;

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

    public static function DRAFT(): HelpTourStatus
    {
        if (!isset(self::$DRAFT)) {
            self::$DRAFT = new HelpTourStatus('draft');
        }
        return self::$DRAFT;
    }
    public static function LIVE(): HelpTourStatus
    {
        if (!isset(self::$LIVE)) {
            self::$LIVE = new HelpTourStatus('live');
        }
        return self::$LIVE;
    }
    public static function ARCHIVED(): HelpTourStatus
    {
        if (!isset(self::$ARCHIVED)) {
            self::$ARCHIVED = new HelpTourStatus('archived');
        }
        return self::$ARCHIVED;
    }
}
