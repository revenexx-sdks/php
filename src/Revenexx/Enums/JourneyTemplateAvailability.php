<?php

namespace Revenexx\Enums;

use JsonSerializable;

class JourneyTemplateAvailability implements JsonSerializable
{
    private static JourneyTemplateAvailability $AVAILABLE;
    private static JourneyTemplateAvailability $PLANNED;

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

    public static function AVAILABLE(): JourneyTemplateAvailability
    {
        if (!isset(self::$AVAILABLE)) {
            self::$AVAILABLE = new JourneyTemplateAvailability('available');
        }
        return self::$AVAILABLE;
    }
    public static function PLANNED(): JourneyTemplateAvailability
    {
        if (!isset(self::$PLANNED)) {
            self::$PLANNED = new JourneyTemplateAvailability('planned');
        }
        return self::$PLANNED;
    }
}
