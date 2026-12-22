<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SitesCreateBuildRuntime implements JsonSerializable
{
    private static SitesCreateBuildRuntime $NODE18_0;
    private static SitesCreateBuildRuntime $NODE20_0;
    private static SitesCreateBuildRuntime $NODE22;
    private static SitesCreateBuildRuntime $NODE23;
    private static SitesCreateBuildRuntime $NODE24;
    private static SitesCreateBuildRuntime $NODE25;
    private static SitesCreateBuildRuntime $PHP8_1;
    private static SitesCreateBuildRuntime $PHP8_2;
    private static SitesCreateBuildRuntime $PHP8_3;
    private static SitesCreateBuildRuntime $PHP8_4;
    private static SitesCreateBuildRuntime $RUBY3_1;
    private static SitesCreateBuildRuntime $RUBY3_2;
    private static SitesCreateBuildRuntime $RUBY3_3;
    private static SitesCreateBuildRuntime $RUBY3_4;
    private static SitesCreateBuildRuntime $RUBY4_0;
    private static SitesCreateBuildRuntime $PYTHON3_9;
    private static SitesCreateBuildRuntime $PYTHON3_10;
    private static SitesCreateBuildRuntime $PYTHON3_11;
    private static SitesCreateBuildRuntime $PYTHON3_12;
    private static SitesCreateBuildRuntime $PYTHON3_13;
    private static SitesCreateBuildRuntime $PYTHON3_14;
    private static SitesCreateBuildRuntime $PYTHONML3_11;
    private static SitesCreateBuildRuntime $PYTHONML3_12;
    private static SitesCreateBuildRuntime $PYTHONML3_13;
    private static SitesCreateBuildRuntime $DENO1_46;
    private static SitesCreateBuildRuntime $DENO2_0;
    private static SitesCreateBuildRuntime $DENO2_5;
    private static SitesCreateBuildRuntime $DENO2_6;
    private static SitesCreateBuildRuntime $DART2_18;
    private static SitesCreateBuildRuntime $DART2_19;
    private static SitesCreateBuildRuntime $DART3_0;
    private static SitesCreateBuildRuntime $DART3_1;
    private static SitesCreateBuildRuntime $DART3_3;
    private static SitesCreateBuildRuntime $DART3_5;
    private static SitesCreateBuildRuntime $DART3_8;
    private static SitesCreateBuildRuntime $DART3_9;
    private static SitesCreateBuildRuntime $DART3_10;
    private static SitesCreateBuildRuntime $DOTNET8_0;
    private static SitesCreateBuildRuntime $DOTNET10;
    private static SitesCreateBuildRuntime $JAVA8_0;
    private static SitesCreateBuildRuntime $JAVA11_0;
    private static SitesCreateBuildRuntime $JAVA17_0;
    private static SitesCreateBuildRuntime $JAVA21_0;
    private static SitesCreateBuildRuntime $JAVA22;
    private static SitesCreateBuildRuntime $JAVA25;
    private static SitesCreateBuildRuntime $SWIFT5_8;
    private static SitesCreateBuildRuntime $SWIFT5_9;
    private static SitesCreateBuildRuntime $SWIFT5_10;
    private static SitesCreateBuildRuntime $SWIFT6_2;
    private static SitesCreateBuildRuntime $KOTLIN1_8;
    private static SitesCreateBuildRuntime $KOTLIN1_9;
    private static SitesCreateBuildRuntime $KOTLIN2_0;
    private static SitesCreateBuildRuntime $KOTLIN2_3;
    private static SitesCreateBuildRuntime $CPP17;
    private static SitesCreateBuildRuntime $CPP20;
    private static SitesCreateBuildRuntime $CPP23;
    private static SitesCreateBuildRuntime $BUN1_0;
    private static SitesCreateBuildRuntime $BUN1_1;
    private static SitesCreateBuildRuntime $BUN1_2;
    private static SitesCreateBuildRuntime $BUN1_3;
    private static SitesCreateBuildRuntime $GO1_23;
    private static SitesCreateBuildRuntime $GO1_24;
    private static SitesCreateBuildRuntime $GO1_25;
    private static SitesCreateBuildRuntime $GO1_26;
    private static SitesCreateBuildRuntime $STATIC1;
    private static SitesCreateBuildRuntime $FLUTTER3_24;
    private static SitesCreateBuildRuntime $FLUTTER3_27;
    private static SitesCreateBuildRuntime $FLUTTER3_29;
    private static SitesCreateBuildRuntime $FLUTTER3_32;
    private static SitesCreateBuildRuntime $FLUTTER3_35;
    private static SitesCreateBuildRuntime $FLUTTER3_38;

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

    public static function NODE18_0(): SitesCreateBuildRuntime
    {
        if (!isset(self::$NODE18_0)) {
            self::$NODE18_0 = new SitesCreateBuildRuntime('node-18.0');
        }
        return self::$NODE18_0;
    }
    public static function NODE20_0(): SitesCreateBuildRuntime
    {
        if (!isset(self::$NODE20_0)) {
            self::$NODE20_0 = new SitesCreateBuildRuntime('node-20.0');
        }
        return self::$NODE20_0;
    }
    public static function NODE22(): SitesCreateBuildRuntime
    {
        if (!isset(self::$NODE22)) {
            self::$NODE22 = new SitesCreateBuildRuntime('node-22');
        }
        return self::$NODE22;
    }
    public static function NODE23(): SitesCreateBuildRuntime
    {
        if (!isset(self::$NODE23)) {
            self::$NODE23 = new SitesCreateBuildRuntime('node-23');
        }
        return self::$NODE23;
    }
    public static function NODE24(): SitesCreateBuildRuntime
    {
        if (!isset(self::$NODE24)) {
            self::$NODE24 = new SitesCreateBuildRuntime('node-24');
        }
        return self::$NODE24;
    }
    public static function NODE25(): SitesCreateBuildRuntime
    {
        if (!isset(self::$NODE25)) {
            self::$NODE25 = new SitesCreateBuildRuntime('node-25');
        }
        return self::$NODE25;
    }
    public static function PHP8_1(): SitesCreateBuildRuntime
    {
        if (!isset(self::$PHP8_1)) {
            self::$PHP8_1 = new SitesCreateBuildRuntime('php-8.1');
        }
        return self::$PHP8_1;
    }
    public static function PHP8_2(): SitesCreateBuildRuntime
    {
        if (!isset(self::$PHP8_2)) {
            self::$PHP8_2 = new SitesCreateBuildRuntime('php-8.2');
        }
        return self::$PHP8_2;
    }
    public static function PHP8_3(): SitesCreateBuildRuntime
    {
        if (!isset(self::$PHP8_3)) {
            self::$PHP8_3 = new SitesCreateBuildRuntime('php-8.3');
        }
        return self::$PHP8_3;
    }
    public static function PHP8_4(): SitesCreateBuildRuntime
    {
        if (!isset(self::$PHP8_4)) {
            self::$PHP8_4 = new SitesCreateBuildRuntime('php-8.4');
        }
        return self::$PHP8_4;
    }
    public static function RUBY3_1(): SitesCreateBuildRuntime
    {
        if (!isset(self::$RUBY3_1)) {
            self::$RUBY3_1 = new SitesCreateBuildRuntime('ruby-3.1');
        }
        return self::$RUBY3_1;
    }
    public static function RUBY3_2(): SitesCreateBuildRuntime
    {
        if (!isset(self::$RUBY3_2)) {
            self::$RUBY3_2 = new SitesCreateBuildRuntime('ruby-3.2');
        }
        return self::$RUBY3_2;
    }
    public static function RUBY3_3(): SitesCreateBuildRuntime
    {
        if (!isset(self::$RUBY3_3)) {
            self::$RUBY3_3 = new SitesCreateBuildRuntime('ruby-3.3');
        }
        return self::$RUBY3_3;
    }
    public static function RUBY3_4(): SitesCreateBuildRuntime
    {
        if (!isset(self::$RUBY3_4)) {
            self::$RUBY3_4 = new SitesCreateBuildRuntime('ruby-3.4');
        }
        return self::$RUBY3_4;
    }
    public static function RUBY4_0(): SitesCreateBuildRuntime
    {
        if (!isset(self::$RUBY4_0)) {
            self::$RUBY4_0 = new SitesCreateBuildRuntime('ruby-4.0');
        }
        return self::$RUBY4_0;
    }
    public static function PYTHON3_9(): SitesCreateBuildRuntime
    {
        if (!isset(self::$PYTHON3_9)) {
            self::$PYTHON3_9 = new SitesCreateBuildRuntime('python-3.9');
        }
        return self::$PYTHON3_9;
    }
    public static function PYTHON3_10(): SitesCreateBuildRuntime
    {
        if (!isset(self::$PYTHON3_10)) {
            self::$PYTHON3_10 = new SitesCreateBuildRuntime('python-3.10');
        }
        return self::$PYTHON3_10;
    }
    public static function PYTHON3_11(): SitesCreateBuildRuntime
    {
        if (!isset(self::$PYTHON3_11)) {
            self::$PYTHON3_11 = new SitesCreateBuildRuntime('python-3.11');
        }
        return self::$PYTHON3_11;
    }
    public static function PYTHON3_12(): SitesCreateBuildRuntime
    {
        if (!isset(self::$PYTHON3_12)) {
            self::$PYTHON3_12 = new SitesCreateBuildRuntime('python-3.12');
        }
        return self::$PYTHON3_12;
    }
    public static function PYTHON3_13(): SitesCreateBuildRuntime
    {
        if (!isset(self::$PYTHON3_13)) {
            self::$PYTHON3_13 = new SitesCreateBuildRuntime('python-3.13');
        }
        return self::$PYTHON3_13;
    }
    public static function PYTHON3_14(): SitesCreateBuildRuntime
    {
        if (!isset(self::$PYTHON3_14)) {
            self::$PYTHON3_14 = new SitesCreateBuildRuntime('python-3.14');
        }
        return self::$PYTHON3_14;
    }
    public static function PYTHONML3_11(): SitesCreateBuildRuntime
    {
        if (!isset(self::$PYTHONML3_11)) {
            self::$PYTHONML3_11 = new SitesCreateBuildRuntime('python-ml-3.11');
        }
        return self::$PYTHONML3_11;
    }
    public static function PYTHONML3_12(): SitesCreateBuildRuntime
    {
        if (!isset(self::$PYTHONML3_12)) {
            self::$PYTHONML3_12 = new SitesCreateBuildRuntime('python-ml-3.12');
        }
        return self::$PYTHONML3_12;
    }
    public static function PYTHONML3_13(): SitesCreateBuildRuntime
    {
        if (!isset(self::$PYTHONML3_13)) {
            self::$PYTHONML3_13 = new SitesCreateBuildRuntime('python-ml-3.13');
        }
        return self::$PYTHONML3_13;
    }
    public static function DENO1_46(): SitesCreateBuildRuntime
    {
        if (!isset(self::$DENO1_46)) {
            self::$DENO1_46 = new SitesCreateBuildRuntime('deno-1.46');
        }
        return self::$DENO1_46;
    }
    public static function DENO2_0(): SitesCreateBuildRuntime
    {
        if (!isset(self::$DENO2_0)) {
            self::$DENO2_0 = new SitesCreateBuildRuntime('deno-2.0');
        }
        return self::$DENO2_0;
    }
    public static function DENO2_5(): SitesCreateBuildRuntime
    {
        if (!isset(self::$DENO2_5)) {
            self::$DENO2_5 = new SitesCreateBuildRuntime('deno-2.5');
        }
        return self::$DENO2_5;
    }
    public static function DENO2_6(): SitesCreateBuildRuntime
    {
        if (!isset(self::$DENO2_6)) {
            self::$DENO2_6 = new SitesCreateBuildRuntime('deno-2.6');
        }
        return self::$DENO2_6;
    }
    public static function DART2_18(): SitesCreateBuildRuntime
    {
        if (!isset(self::$DART2_18)) {
            self::$DART2_18 = new SitesCreateBuildRuntime('dart-2.18');
        }
        return self::$DART2_18;
    }
    public static function DART2_19(): SitesCreateBuildRuntime
    {
        if (!isset(self::$DART2_19)) {
            self::$DART2_19 = new SitesCreateBuildRuntime('dart-2.19');
        }
        return self::$DART2_19;
    }
    public static function DART3_0(): SitesCreateBuildRuntime
    {
        if (!isset(self::$DART3_0)) {
            self::$DART3_0 = new SitesCreateBuildRuntime('dart-3.0');
        }
        return self::$DART3_0;
    }
    public static function DART3_1(): SitesCreateBuildRuntime
    {
        if (!isset(self::$DART3_1)) {
            self::$DART3_1 = new SitesCreateBuildRuntime('dart-3.1');
        }
        return self::$DART3_1;
    }
    public static function DART3_3(): SitesCreateBuildRuntime
    {
        if (!isset(self::$DART3_3)) {
            self::$DART3_3 = new SitesCreateBuildRuntime('dart-3.3');
        }
        return self::$DART3_3;
    }
    public static function DART3_5(): SitesCreateBuildRuntime
    {
        if (!isset(self::$DART3_5)) {
            self::$DART3_5 = new SitesCreateBuildRuntime('dart-3.5');
        }
        return self::$DART3_5;
    }
    public static function DART3_8(): SitesCreateBuildRuntime
    {
        if (!isset(self::$DART3_8)) {
            self::$DART3_8 = new SitesCreateBuildRuntime('dart-3.8');
        }
        return self::$DART3_8;
    }
    public static function DART3_9(): SitesCreateBuildRuntime
    {
        if (!isset(self::$DART3_9)) {
            self::$DART3_9 = new SitesCreateBuildRuntime('dart-3.9');
        }
        return self::$DART3_9;
    }
    public static function DART3_10(): SitesCreateBuildRuntime
    {
        if (!isset(self::$DART3_10)) {
            self::$DART3_10 = new SitesCreateBuildRuntime('dart-3.10');
        }
        return self::$DART3_10;
    }
    public static function DOTNET8_0(): SitesCreateBuildRuntime
    {
        if (!isset(self::$DOTNET8_0)) {
            self::$DOTNET8_0 = new SitesCreateBuildRuntime('dotnet-8.0');
        }
        return self::$DOTNET8_0;
    }
    public static function DOTNET10(): SitesCreateBuildRuntime
    {
        if (!isset(self::$DOTNET10)) {
            self::$DOTNET10 = new SitesCreateBuildRuntime('dotnet-10');
        }
        return self::$DOTNET10;
    }
    public static function JAVA8_0(): SitesCreateBuildRuntime
    {
        if (!isset(self::$JAVA8_0)) {
            self::$JAVA8_0 = new SitesCreateBuildRuntime('java-8.0');
        }
        return self::$JAVA8_0;
    }
    public static function JAVA11_0(): SitesCreateBuildRuntime
    {
        if (!isset(self::$JAVA11_0)) {
            self::$JAVA11_0 = new SitesCreateBuildRuntime('java-11.0');
        }
        return self::$JAVA11_0;
    }
    public static function JAVA17_0(): SitesCreateBuildRuntime
    {
        if (!isset(self::$JAVA17_0)) {
            self::$JAVA17_0 = new SitesCreateBuildRuntime('java-17.0');
        }
        return self::$JAVA17_0;
    }
    public static function JAVA21_0(): SitesCreateBuildRuntime
    {
        if (!isset(self::$JAVA21_0)) {
            self::$JAVA21_0 = new SitesCreateBuildRuntime('java-21.0');
        }
        return self::$JAVA21_0;
    }
    public static function JAVA22(): SitesCreateBuildRuntime
    {
        if (!isset(self::$JAVA22)) {
            self::$JAVA22 = new SitesCreateBuildRuntime('java-22');
        }
        return self::$JAVA22;
    }
    public static function JAVA25(): SitesCreateBuildRuntime
    {
        if (!isset(self::$JAVA25)) {
            self::$JAVA25 = new SitesCreateBuildRuntime('java-25');
        }
        return self::$JAVA25;
    }
    public static function SWIFT5_8(): SitesCreateBuildRuntime
    {
        if (!isset(self::$SWIFT5_8)) {
            self::$SWIFT5_8 = new SitesCreateBuildRuntime('swift-5.8');
        }
        return self::$SWIFT5_8;
    }
    public static function SWIFT5_9(): SitesCreateBuildRuntime
    {
        if (!isset(self::$SWIFT5_9)) {
            self::$SWIFT5_9 = new SitesCreateBuildRuntime('swift-5.9');
        }
        return self::$SWIFT5_9;
    }
    public static function SWIFT5_10(): SitesCreateBuildRuntime
    {
        if (!isset(self::$SWIFT5_10)) {
            self::$SWIFT5_10 = new SitesCreateBuildRuntime('swift-5.10');
        }
        return self::$SWIFT5_10;
    }
    public static function SWIFT6_2(): SitesCreateBuildRuntime
    {
        if (!isset(self::$SWIFT6_2)) {
            self::$SWIFT6_2 = new SitesCreateBuildRuntime('swift-6.2');
        }
        return self::$SWIFT6_2;
    }
    public static function KOTLIN1_8(): SitesCreateBuildRuntime
    {
        if (!isset(self::$KOTLIN1_8)) {
            self::$KOTLIN1_8 = new SitesCreateBuildRuntime('kotlin-1.8');
        }
        return self::$KOTLIN1_8;
    }
    public static function KOTLIN1_9(): SitesCreateBuildRuntime
    {
        if (!isset(self::$KOTLIN1_9)) {
            self::$KOTLIN1_9 = new SitesCreateBuildRuntime('kotlin-1.9');
        }
        return self::$KOTLIN1_9;
    }
    public static function KOTLIN2_0(): SitesCreateBuildRuntime
    {
        if (!isset(self::$KOTLIN2_0)) {
            self::$KOTLIN2_0 = new SitesCreateBuildRuntime('kotlin-2.0');
        }
        return self::$KOTLIN2_0;
    }
    public static function KOTLIN2_3(): SitesCreateBuildRuntime
    {
        if (!isset(self::$KOTLIN2_3)) {
            self::$KOTLIN2_3 = new SitesCreateBuildRuntime('kotlin-2.3');
        }
        return self::$KOTLIN2_3;
    }
    public static function CPP17(): SitesCreateBuildRuntime
    {
        if (!isset(self::$CPP17)) {
            self::$CPP17 = new SitesCreateBuildRuntime('cpp-17');
        }
        return self::$CPP17;
    }
    public static function CPP20(): SitesCreateBuildRuntime
    {
        if (!isset(self::$CPP20)) {
            self::$CPP20 = new SitesCreateBuildRuntime('cpp-20');
        }
        return self::$CPP20;
    }
    public static function CPP23(): SitesCreateBuildRuntime
    {
        if (!isset(self::$CPP23)) {
            self::$CPP23 = new SitesCreateBuildRuntime('cpp-23');
        }
        return self::$CPP23;
    }
    public static function BUN1_0(): SitesCreateBuildRuntime
    {
        if (!isset(self::$BUN1_0)) {
            self::$BUN1_0 = new SitesCreateBuildRuntime('bun-1.0');
        }
        return self::$BUN1_0;
    }
    public static function BUN1_1(): SitesCreateBuildRuntime
    {
        if (!isset(self::$BUN1_1)) {
            self::$BUN1_1 = new SitesCreateBuildRuntime('bun-1.1');
        }
        return self::$BUN1_1;
    }
    public static function BUN1_2(): SitesCreateBuildRuntime
    {
        if (!isset(self::$BUN1_2)) {
            self::$BUN1_2 = new SitesCreateBuildRuntime('bun-1.2');
        }
        return self::$BUN1_2;
    }
    public static function BUN1_3(): SitesCreateBuildRuntime
    {
        if (!isset(self::$BUN1_3)) {
            self::$BUN1_3 = new SitesCreateBuildRuntime('bun-1.3');
        }
        return self::$BUN1_3;
    }
    public static function GO1_23(): SitesCreateBuildRuntime
    {
        if (!isset(self::$GO1_23)) {
            self::$GO1_23 = new SitesCreateBuildRuntime('go-1.23');
        }
        return self::$GO1_23;
    }
    public static function GO1_24(): SitesCreateBuildRuntime
    {
        if (!isset(self::$GO1_24)) {
            self::$GO1_24 = new SitesCreateBuildRuntime('go-1.24');
        }
        return self::$GO1_24;
    }
    public static function GO1_25(): SitesCreateBuildRuntime
    {
        if (!isset(self::$GO1_25)) {
            self::$GO1_25 = new SitesCreateBuildRuntime('go-1.25');
        }
        return self::$GO1_25;
    }
    public static function GO1_26(): SitesCreateBuildRuntime
    {
        if (!isset(self::$GO1_26)) {
            self::$GO1_26 = new SitesCreateBuildRuntime('go-1.26');
        }
        return self::$GO1_26;
    }
    public static function STATIC1(): SitesCreateBuildRuntime
    {
        if (!isset(self::$STATIC1)) {
            self::$STATIC1 = new SitesCreateBuildRuntime('static-1');
        }
        return self::$STATIC1;
    }
    public static function FLUTTER3_24(): SitesCreateBuildRuntime
    {
        if (!isset(self::$FLUTTER3_24)) {
            self::$FLUTTER3_24 = new SitesCreateBuildRuntime('flutter-3.24');
        }
        return self::$FLUTTER3_24;
    }
    public static function FLUTTER3_27(): SitesCreateBuildRuntime
    {
        if (!isset(self::$FLUTTER3_27)) {
            self::$FLUTTER3_27 = new SitesCreateBuildRuntime('flutter-3.27');
        }
        return self::$FLUTTER3_27;
    }
    public static function FLUTTER3_29(): SitesCreateBuildRuntime
    {
        if (!isset(self::$FLUTTER3_29)) {
            self::$FLUTTER3_29 = new SitesCreateBuildRuntime('flutter-3.29');
        }
        return self::$FLUTTER3_29;
    }
    public static function FLUTTER3_32(): SitesCreateBuildRuntime
    {
        if (!isset(self::$FLUTTER3_32)) {
            self::$FLUTTER3_32 = new SitesCreateBuildRuntime('flutter-3.32');
        }
        return self::$FLUTTER3_32;
    }
    public static function FLUTTER3_35(): SitesCreateBuildRuntime
    {
        if (!isset(self::$FLUTTER3_35)) {
            self::$FLUTTER3_35 = new SitesCreateBuildRuntime('flutter-3.35');
        }
        return self::$FLUTTER3_35;
    }
    public static function FLUTTER3_38(): SitesCreateBuildRuntime
    {
        if (!isset(self::$FLUTTER3_38)) {
            self::$FLUTTER3_38 = new SitesCreateBuildRuntime('flutter-3.38');
        }
        return self::$FLUTTER3_38;
    }
}
