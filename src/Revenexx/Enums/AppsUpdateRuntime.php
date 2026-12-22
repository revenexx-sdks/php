<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AppsUpdateRuntime implements JsonSerializable
{
    private static AppsUpdateRuntime $NODE18_0;
    private static AppsUpdateRuntime $NODE20_0;
    private static AppsUpdateRuntime $NODE22;
    private static AppsUpdateRuntime $NODE23;
    private static AppsUpdateRuntime $NODE24;
    private static AppsUpdateRuntime $NODE25;
    private static AppsUpdateRuntime $PHP8_1;
    private static AppsUpdateRuntime $PHP8_2;
    private static AppsUpdateRuntime $PHP8_3;
    private static AppsUpdateRuntime $PHP8_4;
    private static AppsUpdateRuntime $RUBY3_1;
    private static AppsUpdateRuntime $RUBY3_2;
    private static AppsUpdateRuntime $RUBY3_3;
    private static AppsUpdateRuntime $RUBY3_4;
    private static AppsUpdateRuntime $RUBY4_0;
    private static AppsUpdateRuntime $PYTHON3_9;
    private static AppsUpdateRuntime $PYTHON3_10;
    private static AppsUpdateRuntime $PYTHON3_11;
    private static AppsUpdateRuntime $PYTHON3_12;
    private static AppsUpdateRuntime $PYTHON3_13;
    private static AppsUpdateRuntime $PYTHON3_14;
    private static AppsUpdateRuntime $PYTHONML3_11;
    private static AppsUpdateRuntime $PYTHONML3_12;
    private static AppsUpdateRuntime $PYTHONML3_13;
    private static AppsUpdateRuntime $DENO1_46;
    private static AppsUpdateRuntime $DENO2_0;
    private static AppsUpdateRuntime $DENO2_5;
    private static AppsUpdateRuntime $DENO2_6;
    private static AppsUpdateRuntime $DART2_18;
    private static AppsUpdateRuntime $DART2_19;
    private static AppsUpdateRuntime $DART3_0;
    private static AppsUpdateRuntime $DART3_1;
    private static AppsUpdateRuntime $DART3_3;
    private static AppsUpdateRuntime $DART3_5;
    private static AppsUpdateRuntime $DART3_8;
    private static AppsUpdateRuntime $DART3_9;
    private static AppsUpdateRuntime $DART3_10;
    private static AppsUpdateRuntime $DOTNET8_0;
    private static AppsUpdateRuntime $DOTNET10;
    private static AppsUpdateRuntime $JAVA8_0;
    private static AppsUpdateRuntime $JAVA11_0;
    private static AppsUpdateRuntime $JAVA17_0;
    private static AppsUpdateRuntime $JAVA21_0;
    private static AppsUpdateRuntime $JAVA22;
    private static AppsUpdateRuntime $JAVA25;
    private static AppsUpdateRuntime $SWIFT5_8;
    private static AppsUpdateRuntime $SWIFT5_9;
    private static AppsUpdateRuntime $SWIFT5_10;
    private static AppsUpdateRuntime $SWIFT6_2;
    private static AppsUpdateRuntime $KOTLIN1_8;
    private static AppsUpdateRuntime $KOTLIN1_9;
    private static AppsUpdateRuntime $KOTLIN2_0;
    private static AppsUpdateRuntime $KOTLIN2_3;
    private static AppsUpdateRuntime $CPP17;
    private static AppsUpdateRuntime $CPP20;
    private static AppsUpdateRuntime $CPP23;
    private static AppsUpdateRuntime $BUN1_0;
    private static AppsUpdateRuntime $BUN1_1;
    private static AppsUpdateRuntime $BUN1_2;
    private static AppsUpdateRuntime $BUN1_3;
    private static AppsUpdateRuntime $GO1_23;
    private static AppsUpdateRuntime $GO1_24;
    private static AppsUpdateRuntime $GO1_25;
    private static AppsUpdateRuntime $GO1_26;
    private static AppsUpdateRuntime $STATIC1;
    private static AppsUpdateRuntime $FLUTTER3_24;
    private static AppsUpdateRuntime $FLUTTER3_27;
    private static AppsUpdateRuntime $FLUTTER3_29;
    private static AppsUpdateRuntime $FLUTTER3_32;
    private static AppsUpdateRuntime $FLUTTER3_35;
    private static AppsUpdateRuntime $FLUTTER3_38;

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

    public static function NODE18_0(): AppsUpdateRuntime
    {
        if (!isset(self::$NODE18_0)) {
            self::$NODE18_0 = new AppsUpdateRuntime('node-18.0');
        }
        return self::$NODE18_0;
    }
    public static function NODE20_0(): AppsUpdateRuntime
    {
        if (!isset(self::$NODE20_0)) {
            self::$NODE20_0 = new AppsUpdateRuntime('node-20.0');
        }
        return self::$NODE20_0;
    }
    public static function NODE22(): AppsUpdateRuntime
    {
        if (!isset(self::$NODE22)) {
            self::$NODE22 = new AppsUpdateRuntime('node-22');
        }
        return self::$NODE22;
    }
    public static function NODE23(): AppsUpdateRuntime
    {
        if (!isset(self::$NODE23)) {
            self::$NODE23 = new AppsUpdateRuntime('node-23');
        }
        return self::$NODE23;
    }
    public static function NODE24(): AppsUpdateRuntime
    {
        if (!isset(self::$NODE24)) {
            self::$NODE24 = new AppsUpdateRuntime('node-24');
        }
        return self::$NODE24;
    }
    public static function NODE25(): AppsUpdateRuntime
    {
        if (!isset(self::$NODE25)) {
            self::$NODE25 = new AppsUpdateRuntime('node-25');
        }
        return self::$NODE25;
    }
    public static function PHP8_1(): AppsUpdateRuntime
    {
        if (!isset(self::$PHP8_1)) {
            self::$PHP8_1 = new AppsUpdateRuntime('php-8.1');
        }
        return self::$PHP8_1;
    }
    public static function PHP8_2(): AppsUpdateRuntime
    {
        if (!isset(self::$PHP8_2)) {
            self::$PHP8_2 = new AppsUpdateRuntime('php-8.2');
        }
        return self::$PHP8_2;
    }
    public static function PHP8_3(): AppsUpdateRuntime
    {
        if (!isset(self::$PHP8_3)) {
            self::$PHP8_3 = new AppsUpdateRuntime('php-8.3');
        }
        return self::$PHP8_3;
    }
    public static function PHP8_4(): AppsUpdateRuntime
    {
        if (!isset(self::$PHP8_4)) {
            self::$PHP8_4 = new AppsUpdateRuntime('php-8.4');
        }
        return self::$PHP8_4;
    }
    public static function RUBY3_1(): AppsUpdateRuntime
    {
        if (!isset(self::$RUBY3_1)) {
            self::$RUBY3_1 = new AppsUpdateRuntime('ruby-3.1');
        }
        return self::$RUBY3_1;
    }
    public static function RUBY3_2(): AppsUpdateRuntime
    {
        if (!isset(self::$RUBY3_2)) {
            self::$RUBY3_2 = new AppsUpdateRuntime('ruby-3.2');
        }
        return self::$RUBY3_2;
    }
    public static function RUBY3_3(): AppsUpdateRuntime
    {
        if (!isset(self::$RUBY3_3)) {
            self::$RUBY3_3 = new AppsUpdateRuntime('ruby-3.3');
        }
        return self::$RUBY3_3;
    }
    public static function RUBY3_4(): AppsUpdateRuntime
    {
        if (!isset(self::$RUBY3_4)) {
            self::$RUBY3_4 = new AppsUpdateRuntime('ruby-3.4');
        }
        return self::$RUBY3_4;
    }
    public static function RUBY4_0(): AppsUpdateRuntime
    {
        if (!isset(self::$RUBY4_0)) {
            self::$RUBY4_0 = new AppsUpdateRuntime('ruby-4.0');
        }
        return self::$RUBY4_0;
    }
    public static function PYTHON3_9(): AppsUpdateRuntime
    {
        if (!isset(self::$PYTHON3_9)) {
            self::$PYTHON3_9 = new AppsUpdateRuntime('python-3.9');
        }
        return self::$PYTHON3_9;
    }
    public static function PYTHON3_10(): AppsUpdateRuntime
    {
        if (!isset(self::$PYTHON3_10)) {
            self::$PYTHON3_10 = new AppsUpdateRuntime('python-3.10');
        }
        return self::$PYTHON3_10;
    }
    public static function PYTHON3_11(): AppsUpdateRuntime
    {
        if (!isset(self::$PYTHON3_11)) {
            self::$PYTHON3_11 = new AppsUpdateRuntime('python-3.11');
        }
        return self::$PYTHON3_11;
    }
    public static function PYTHON3_12(): AppsUpdateRuntime
    {
        if (!isset(self::$PYTHON3_12)) {
            self::$PYTHON3_12 = new AppsUpdateRuntime('python-3.12');
        }
        return self::$PYTHON3_12;
    }
    public static function PYTHON3_13(): AppsUpdateRuntime
    {
        if (!isset(self::$PYTHON3_13)) {
            self::$PYTHON3_13 = new AppsUpdateRuntime('python-3.13');
        }
        return self::$PYTHON3_13;
    }
    public static function PYTHON3_14(): AppsUpdateRuntime
    {
        if (!isset(self::$PYTHON3_14)) {
            self::$PYTHON3_14 = new AppsUpdateRuntime('python-3.14');
        }
        return self::$PYTHON3_14;
    }
    public static function PYTHONML3_11(): AppsUpdateRuntime
    {
        if (!isset(self::$PYTHONML3_11)) {
            self::$PYTHONML3_11 = new AppsUpdateRuntime('python-ml-3.11');
        }
        return self::$PYTHONML3_11;
    }
    public static function PYTHONML3_12(): AppsUpdateRuntime
    {
        if (!isset(self::$PYTHONML3_12)) {
            self::$PYTHONML3_12 = new AppsUpdateRuntime('python-ml-3.12');
        }
        return self::$PYTHONML3_12;
    }
    public static function PYTHONML3_13(): AppsUpdateRuntime
    {
        if (!isset(self::$PYTHONML3_13)) {
            self::$PYTHONML3_13 = new AppsUpdateRuntime('python-ml-3.13');
        }
        return self::$PYTHONML3_13;
    }
    public static function DENO1_46(): AppsUpdateRuntime
    {
        if (!isset(self::$DENO1_46)) {
            self::$DENO1_46 = new AppsUpdateRuntime('deno-1.46');
        }
        return self::$DENO1_46;
    }
    public static function DENO2_0(): AppsUpdateRuntime
    {
        if (!isset(self::$DENO2_0)) {
            self::$DENO2_0 = new AppsUpdateRuntime('deno-2.0');
        }
        return self::$DENO2_0;
    }
    public static function DENO2_5(): AppsUpdateRuntime
    {
        if (!isset(self::$DENO2_5)) {
            self::$DENO2_5 = new AppsUpdateRuntime('deno-2.5');
        }
        return self::$DENO2_5;
    }
    public static function DENO2_6(): AppsUpdateRuntime
    {
        if (!isset(self::$DENO2_6)) {
            self::$DENO2_6 = new AppsUpdateRuntime('deno-2.6');
        }
        return self::$DENO2_6;
    }
    public static function DART2_18(): AppsUpdateRuntime
    {
        if (!isset(self::$DART2_18)) {
            self::$DART2_18 = new AppsUpdateRuntime('dart-2.18');
        }
        return self::$DART2_18;
    }
    public static function DART2_19(): AppsUpdateRuntime
    {
        if (!isset(self::$DART2_19)) {
            self::$DART2_19 = new AppsUpdateRuntime('dart-2.19');
        }
        return self::$DART2_19;
    }
    public static function DART3_0(): AppsUpdateRuntime
    {
        if (!isset(self::$DART3_0)) {
            self::$DART3_0 = new AppsUpdateRuntime('dart-3.0');
        }
        return self::$DART3_0;
    }
    public static function DART3_1(): AppsUpdateRuntime
    {
        if (!isset(self::$DART3_1)) {
            self::$DART3_1 = new AppsUpdateRuntime('dart-3.1');
        }
        return self::$DART3_1;
    }
    public static function DART3_3(): AppsUpdateRuntime
    {
        if (!isset(self::$DART3_3)) {
            self::$DART3_3 = new AppsUpdateRuntime('dart-3.3');
        }
        return self::$DART3_3;
    }
    public static function DART3_5(): AppsUpdateRuntime
    {
        if (!isset(self::$DART3_5)) {
            self::$DART3_5 = new AppsUpdateRuntime('dart-3.5');
        }
        return self::$DART3_5;
    }
    public static function DART3_8(): AppsUpdateRuntime
    {
        if (!isset(self::$DART3_8)) {
            self::$DART3_8 = new AppsUpdateRuntime('dart-3.8');
        }
        return self::$DART3_8;
    }
    public static function DART3_9(): AppsUpdateRuntime
    {
        if (!isset(self::$DART3_9)) {
            self::$DART3_9 = new AppsUpdateRuntime('dart-3.9');
        }
        return self::$DART3_9;
    }
    public static function DART3_10(): AppsUpdateRuntime
    {
        if (!isset(self::$DART3_10)) {
            self::$DART3_10 = new AppsUpdateRuntime('dart-3.10');
        }
        return self::$DART3_10;
    }
    public static function DOTNET8_0(): AppsUpdateRuntime
    {
        if (!isset(self::$DOTNET8_0)) {
            self::$DOTNET8_0 = new AppsUpdateRuntime('dotnet-8.0');
        }
        return self::$DOTNET8_0;
    }
    public static function DOTNET10(): AppsUpdateRuntime
    {
        if (!isset(self::$DOTNET10)) {
            self::$DOTNET10 = new AppsUpdateRuntime('dotnet-10');
        }
        return self::$DOTNET10;
    }
    public static function JAVA8_0(): AppsUpdateRuntime
    {
        if (!isset(self::$JAVA8_0)) {
            self::$JAVA8_0 = new AppsUpdateRuntime('java-8.0');
        }
        return self::$JAVA8_0;
    }
    public static function JAVA11_0(): AppsUpdateRuntime
    {
        if (!isset(self::$JAVA11_0)) {
            self::$JAVA11_0 = new AppsUpdateRuntime('java-11.0');
        }
        return self::$JAVA11_0;
    }
    public static function JAVA17_0(): AppsUpdateRuntime
    {
        if (!isset(self::$JAVA17_0)) {
            self::$JAVA17_0 = new AppsUpdateRuntime('java-17.0');
        }
        return self::$JAVA17_0;
    }
    public static function JAVA21_0(): AppsUpdateRuntime
    {
        if (!isset(self::$JAVA21_0)) {
            self::$JAVA21_0 = new AppsUpdateRuntime('java-21.0');
        }
        return self::$JAVA21_0;
    }
    public static function JAVA22(): AppsUpdateRuntime
    {
        if (!isset(self::$JAVA22)) {
            self::$JAVA22 = new AppsUpdateRuntime('java-22');
        }
        return self::$JAVA22;
    }
    public static function JAVA25(): AppsUpdateRuntime
    {
        if (!isset(self::$JAVA25)) {
            self::$JAVA25 = new AppsUpdateRuntime('java-25');
        }
        return self::$JAVA25;
    }
    public static function SWIFT5_8(): AppsUpdateRuntime
    {
        if (!isset(self::$SWIFT5_8)) {
            self::$SWIFT5_8 = new AppsUpdateRuntime('swift-5.8');
        }
        return self::$SWIFT5_8;
    }
    public static function SWIFT5_9(): AppsUpdateRuntime
    {
        if (!isset(self::$SWIFT5_9)) {
            self::$SWIFT5_9 = new AppsUpdateRuntime('swift-5.9');
        }
        return self::$SWIFT5_9;
    }
    public static function SWIFT5_10(): AppsUpdateRuntime
    {
        if (!isset(self::$SWIFT5_10)) {
            self::$SWIFT5_10 = new AppsUpdateRuntime('swift-5.10');
        }
        return self::$SWIFT5_10;
    }
    public static function SWIFT6_2(): AppsUpdateRuntime
    {
        if (!isset(self::$SWIFT6_2)) {
            self::$SWIFT6_2 = new AppsUpdateRuntime('swift-6.2');
        }
        return self::$SWIFT6_2;
    }
    public static function KOTLIN1_8(): AppsUpdateRuntime
    {
        if (!isset(self::$KOTLIN1_8)) {
            self::$KOTLIN1_8 = new AppsUpdateRuntime('kotlin-1.8');
        }
        return self::$KOTLIN1_8;
    }
    public static function KOTLIN1_9(): AppsUpdateRuntime
    {
        if (!isset(self::$KOTLIN1_9)) {
            self::$KOTLIN1_9 = new AppsUpdateRuntime('kotlin-1.9');
        }
        return self::$KOTLIN1_9;
    }
    public static function KOTLIN2_0(): AppsUpdateRuntime
    {
        if (!isset(self::$KOTLIN2_0)) {
            self::$KOTLIN2_0 = new AppsUpdateRuntime('kotlin-2.0');
        }
        return self::$KOTLIN2_0;
    }
    public static function KOTLIN2_3(): AppsUpdateRuntime
    {
        if (!isset(self::$KOTLIN2_3)) {
            self::$KOTLIN2_3 = new AppsUpdateRuntime('kotlin-2.3');
        }
        return self::$KOTLIN2_3;
    }
    public static function CPP17(): AppsUpdateRuntime
    {
        if (!isset(self::$CPP17)) {
            self::$CPP17 = new AppsUpdateRuntime('cpp-17');
        }
        return self::$CPP17;
    }
    public static function CPP20(): AppsUpdateRuntime
    {
        if (!isset(self::$CPP20)) {
            self::$CPP20 = new AppsUpdateRuntime('cpp-20');
        }
        return self::$CPP20;
    }
    public static function CPP23(): AppsUpdateRuntime
    {
        if (!isset(self::$CPP23)) {
            self::$CPP23 = new AppsUpdateRuntime('cpp-23');
        }
        return self::$CPP23;
    }
    public static function BUN1_0(): AppsUpdateRuntime
    {
        if (!isset(self::$BUN1_0)) {
            self::$BUN1_0 = new AppsUpdateRuntime('bun-1.0');
        }
        return self::$BUN1_0;
    }
    public static function BUN1_1(): AppsUpdateRuntime
    {
        if (!isset(self::$BUN1_1)) {
            self::$BUN1_1 = new AppsUpdateRuntime('bun-1.1');
        }
        return self::$BUN1_1;
    }
    public static function BUN1_2(): AppsUpdateRuntime
    {
        if (!isset(self::$BUN1_2)) {
            self::$BUN1_2 = new AppsUpdateRuntime('bun-1.2');
        }
        return self::$BUN1_2;
    }
    public static function BUN1_3(): AppsUpdateRuntime
    {
        if (!isset(self::$BUN1_3)) {
            self::$BUN1_3 = new AppsUpdateRuntime('bun-1.3');
        }
        return self::$BUN1_3;
    }
    public static function GO1_23(): AppsUpdateRuntime
    {
        if (!isset(self::$GO1_23)) {
            self::$GO1_23 = new AppsUpdateRuntime('go-1.23');
        }
        return self::$GO1_23;
    }
    public static function GO1_24(): AppsUpdateRuntime
    {
        if (!isset(self::$GO1_24)) {
            self::$GO1_24 = new AppsUpdateRuntime('go-1.24');
        }
        return self::$GO1_24;
    }
    public static function GO1_25(): AppsUpdateRuntime
    {
        if (!isset(self::$GO1_25)) {
            self::$GO1_25 = new AppsUpdateRuntime('go-1.25');
        }
        return self::$GO1_25;
    }
    public static function GO1_26(): AppsUpdateRuntime
    {
        if (!isset(self::$GO1_26)) {
            self::$GO1_26 = new AppsUpdateRuntime('go-1.26');
        }
        return self::$GO1_26;
    }
    public static function STATIC1(): AppsUpdateRuntime
    {
        if (!isset(self::$STATIC1)) {
            self::$STATIC1 = new AppsUpdateRuntime('static-1');
        }
        return self::$STATIC1;
    }
    public static function FLUTTER3_24(): AppsUpdateRuntime
    {
        if (!isset(self::$FLUTTER3_24)) {
            self::$FLUTTER3_24 = new AppsUpdateRuntime('flutter-3.24');
        }
        return self::$FLUTTER3_24;
    }
    public static function FLUTTER3_27(): AppsUpdateRuntime
    {
        if (!isset(self::$FLUTTER3_27)) {
            self::$FLUTTER3_27 = new AppsUpdateRuntime('flutter-3.27');
        }
        return self::$FLUTTER3_27;
    }
    public static function FLUTTER3_29(): AppsUpdateRuntime
    {
        if (!isset(self::$FLUTTER3_29)) {
            self::$FLUTTER3_29 = new AppsUpdateRuntime('flutter-3.29');
        }
        return self::$FLUTTER3_29;
    }
    public static function FLUTTER3_32(): AppsUpdateRuntime
    {
        if (!isset(self::$FLUTTER3_32)) {
            self::$FLUTTER3_32 = new AppsUpdateRuntime('flutter-3.32');
        }
        return self::$FLUTTER3_32;
    }
    public static function FLUTTER3_35(): AppsUpdateRuntime
    {
        if (!isset(self::$FLUTTER3_35)) {
            self::$FLUTTER3_35 = new AppsUpdateRuntime('flutter-3.35');
        }
        return self::$FLUTTER3_35;
    }
    public static function FLUTTER3_38(): AppsUpdateRuntime
    {
        if (!isset(self::$FLUTTER3_38)) {
            self::$FLUTTER3_38 = new AppsUpdateRuntime('flutter-3.38');
        }
        return self::$FLUTTER3_38;
    }
}
