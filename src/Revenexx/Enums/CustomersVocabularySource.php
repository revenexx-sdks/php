<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CustomersVocabularySource implements JsonSerializable
{
    private static CustomersVocabularySource $SCHEMA;
    private static CustomersVocabularySource $TABLE;
    private static CustomersVocabularySource $TENANT;
    private static CustomersVocabularySource $DEFAULTS;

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

    public static function SCHEMA(): CustomersVocabularySource
    {
        if (!isset(self::$SCHEMA)) {
            self::$SCHEMA = new CustomersVocabularySource('schema');
        }
        return self::$SCHEMA;
    }
    public static function TABLE(): CustomersVocabularySource
    {
        if (!isset(self::$TABLE)) {
            self::$TABLE = new CustomersVocabularySource('table');
        }
        return self::$TABLE;
    }
    public static function TENANT(): CustomersVocabularySource
    {
        if (!isset(self::$TENANT)) {
            self::$TENANT = new CustomersVocabularySource('tenant');
        }
        return self::$TENANT;
    }
    public static function DEFAULTS(): CustomersVocabularySource
    {
        if (!isset(self::$DEFAULTS)) {
            self::$DEFAULTS = new CustomersVocabularySource('defaults');
        }
        return self::$DEFAULTS;
    }
}
