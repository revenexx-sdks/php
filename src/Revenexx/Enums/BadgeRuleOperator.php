<?php

namespace Revenexx\Enums;

use JsonSerializable;

class BadgeRuleOperator implements JsonSerializable
{
    private static BadgeRuleOperator $EQ;
    private static BadgeRuleOperator $NEQ;
    private static BadgeRuleOperator $GT;
    private static BadgeRuleOperator $GTE;
    private static BadgeRuleOperator $LT;
    private static BadgeRuleOperator $LTE;
    private static BadgeRuleOperator $IN;
    private static BadgeRuleOperator $CONTAINS;
    private static BadgeRuleOperator $STARTSWITH;
    private static BadgeRuleOperator $ENDSWITH;
    private static BadgeRuleOperator $ISEMPTY;
    private static BadgeRuleOperator $ISNOTEMPTY;
    private static BadgeRuleOperator $WITHINDAYS;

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

    public static function EQ(): BadgeRuleOperator
    {
        if (!isset(self::$EQ)) {
            self::$EQ = new BadgeRuleOperator('eq');
        }
        return self::$EQ;
    }
    public static function NEQ(): BadgeRuleOperator
    {
        if (!isset(self::$NEQ)) {
            self::$NEQ = new BadgeRuleOperator('neq');
        }
        return self::$NEQ;
    }
    public static function GT(): BadgeRuleOperator
    {
        if (!isset(self::$GT)) {
            self::$GT = new BadgeRuleOperator('gt');
        }
        return self::$GT;
    }
    public static function GTE(): BadgeRuleOperator
    {
        if (!isset(self::$GTE)) {
            self::$GTE = new BadgeRuleOperator('gte');
        }
        return self::$GTE;
    }
    public static function LT(): BadgeRuleOperator
    {
        if (!isset(self::$LT)) {
            self::$LT = new BadgeRuleOperator('lt');
        }
        return self::$LT;
    }
    public static function LTE(): BadgeRuleOperator
    {
        if (!isset(self::$LTE)) {
            self::$LTE = new BadgeRuleOperator('lte');
        }
        return self::$LTE;
    }
    public static function IN(): BadgeRuleOperator
    {
        if (!isset(self::$IN)) {
            self::$IN = new BadgeRuleOperator('in');
        }
        return self::$IN;
    }
    public static function CONTAINS(): BadgeRuleOperator
    {
        if (!isset(self::$CONTAINS)) {
            self::$CONTAINS = new BadgeRuleOperator('contains');
        }
        return self::$CONTAINS;
    }
    public static function STARTSWITH(): BadgeRuleOperator
    {
        if (!isset(self::$STARTSWITH)) {
            self::$STARTSWITH = new BadgeRuleOperator('starts_with');
        }
        return self::$STARTSWITH;
    }
    public static function ENDSWITH(): BadgeRuleOperator
    {
        if (!isset(self::$ENDSWITH)) {
            self::$ENDSWITH = new BadgeRuleOperator('ends_with');
        }
        return self::$ENDSWITH;
    }
    public static function ISEMPTY(): BadgeRuleOperator
    {
        if (!isset(self::$ISEMPTY)) {
            self::$ISEMPTY = new BadgeRuleOperator('is_empty');
        }
        return self::$ISEMPTY;
    }
    public static function ISNOTEMPTY(): BadgeRuleOperator
    {
        if (!isset(self::$ISNOTEMPTY)) {
            self::$ISNOTEMPTY = new BadgeRuleOperator('is_not_empty');
        }
        return self::$ISNOTEMPTY;
    }
    public static function WITHINDAYS(): BadgeRuleOperator
    {
        if (!isset(self::$WITHINDAYS)) {
            self::$WITHINDAYS = new BadgeRuleOperator('within_days');
        }
        return self::$WITHINDAYS;
    }
}
