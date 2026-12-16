<?php

namespace Revenexx\Enums;

use JsonSerializable;

class FormSummaryAttentionKey implements JsonSerializable
{
    private static FormSummaryAttentionKey $SUBMISSIONSUNREAD;
    private static FormSummaryAttentionKey $FORMSUNPUBLISHED;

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

    public static function SUBMISSIONSUNREAD(): FormSummaryAttentionKey
    {
        if (!isset(self::$SUBMISSIONSUNREAD)) {
            self::$SUBMISSIONSUNREAD = new FormSummaryAttentionKey('submissions_unread');
        }
        return self::$SUBMISSIONSUNREAD;
    }
    public static function FORMSUNPUBLISHED(): FormSummaryAttentionKey
    {
        if (!isset(self::$FORMSUNPUBLISHED)) {
            self::$FORMSUNPUBLISHED = new FormSummaryAttentionKey('forms_unpublished');
        }
        return self::$FORMSUNPUBLISHED;
    }
}
