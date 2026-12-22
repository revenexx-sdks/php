<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SitesUpdateBuildRuntime implements JsonSerializable
{
    private static SitesUpdateBuildRuntime $NODE18_0;
    private static SitesUpdateBuildRuntime $NODE20_0;
    private static SitesUpdateBuildRuntime $NODE22;
    private static SitesUpdateBuildRuntime $NODE23;
    private static SitesUpdateBuildRuntime $NODE24;
    private static SitesUpdateBuildRuntime $NODE25;
    private static SitesUpdateBuildRuntime $PHP8_1;
    private static SitesUpdateBuildRuntime $PHP8_2;
    private static SitesUpdateBuildRuntime $PHP8_3;
    private static SitesUpdateBuildRuntime $PHP8_4;
    private static SitesUpdateBuildRuntime $RUBY3_1;
    private static SitesUpdateBuildRuntime $RUBY3_2;
    private static SitesUpdateBuildRuntime $RUBY3_3;
    private static SitesUpdateBuildRuntime $RUBY3_4;
    private static SitesUpdateBuildRuntime $RUBY4_0;
    private static SitesUpdateBuildRuntime $PYTHON3_9;
    private static SitesUpdateBuildRuntime $PYTHON3_10;
    private static SitesUpdateBuildRuntime $PYTHON3_11;
    private static SitesUpdateBuildRuntime $PYTHON3_12;
    private static SitesUpdateBuildRuntime $PYTHON3_13;
    private static SitesUpdateBuildRuntime $PYTHON3_14;
    private static SitesUpdateBuildRuntime $PYTHONML3_11;
    private static SitesUpdateBuildRuntime $PYTHONML3_12;
    private static SitesUpdateBuildRuntime $PYTHONML3_13;
    private static SitesUpdateBuildRuntime $DENO1_46;
    private static SitesUpdateBuildRuntime $DENO2_0;
    private static SitesUpdateBuildRuntime $DENO2_5;
    private static SitesUpdateBuildRuntime $DENO2_6;
    private static SitesUpdateBuildRuntime $DART2_18;
    private static SitesUpdateBuildRuntime $DART2_19;
    private static SitesUpdateBuildRuntime $DART3_0;
    private static SitesUpdateBuildRuntime $DART3_1;
    private static SitesUpdateBuildRuntime $DART3_3;
    private static SitesUpdateBuildRuntime $DART3_5;
    private static SitesUpdateBuildRuntime $DART3_8;
    private static SitesUpdateBuildRuntime $DART3_9;
    private static SitesUpdateBuildRuntime $DART3_10;
    private static SitesUpdateBuildRuntime $DOTNET8_0;
    private static SitesUpdateBuildRuntime $DOTNET10;
    private static SitesUpdateBuildRuntime $JAVA8_0;
    private static SitesUpdateBuildRuntime $JAVA11_0;
    private static SitesUpdateBuildRuntime $JAVA17_0;
    private static SitesUpdateBuildRuntime $JAVA21_0;
    private static SitesUpdateBuildRuntime $JAVA22;
    private static SitesUpdateBuildRuntime $JAVA25;
    private static SitesUpdateBuildRuntime $SWIFT5_8;
    private static SitesUpdateBuildRuntime $SWIFT5_9;
    private static SitesUpdateBuildRuntime $SWIFT5_10;
    private static SitesUpdateBuildRuntime $SWIFT6_2;
    private static SitesUpdateBuildRuntime $KOTLIN1_8;
    private static SitesUpdateBuildRuntime $KOTLIN1_9;
    private static SitesUpdateBuildRuntime $KOTLIN2_0;
    private static SitesUpdateBuildRuntime $KOTLIN2_3;
    private static SitesUpdateBuildRuntime $CPP17;
    private static SitesUpdateBuildRuntime $CPP20;
    private static SitesUpdateBuildRuntime $CPP23;
    private static SitesUpdateBuildRuntime $BUN1_0;
    private static SitesUpdateBuildRuntime $BUN1_1;
    private static SitesUpdateBuildRuntime $BUN1_2;
    private static SitesUpdateBuildRuntime $BUN1_3;
    private static SitesUpdateBuildRuntime $GO1_23;
    private static SitesUpdateBuildRuntime $GO1_24;
    private static SitesUpdateBuildRuntime $GO1_25;
    private static SitesUpdateBuildRuntime $GO1_26;
    private static SitesUpdateBuildRuntime $STATIC1;
    private static SitesUpdateBuildRuntime $FLUTTER3_24;
    private static SitesUpdateBuildRuntime $FLUTTER3_27;
    private static SitesUpdateBuildRuntime $FLUTTER3_29;
    private static SitesUpdateBuildRuntime $FLUTTER3_32;
    private static SitesUpdateBuildRuntime $FLUTTER3_35;
    private static SitesUpdateBuildRuntime $FLUTTER3_38;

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

    public static function NODE18_0(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$NODE18_0)) {
            self::$NODE18_0 = new SitesUpdateBuildRuntime('node-18.0');
        }
        return self::$NODE18_0;
    }
    public static function NODE20_0(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$NODE20_0)) {
            self::$NODE20_0 = new SitesUpdateBuildRuntime('node-20.0');
        }
        return self::$NODE20_0;
    }
    public static function NODE22(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$NODE22)) {
            self::$NODE22 = new SitesUpdateBuildRuntime('node-22');
        }
        return self::$NODE22;
    }
    public static function NODE23(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$NODE23)) {
            self::$NODE23 = new SitesUpdateBuildRuntime('node-23');
        }
        return self::$NODE23;
    }
    public static function NODE24(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$NODE24)) {
            self::$NODE24 = new SitesUpdateBuildRuntime('node-24');
        }
        return self::$NODE24;
    }
    public static function NODE25(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$NODE25)) {
            self::$NODE25 = new SitesUpdateBuildRuntime('node-25');
        }
        return self::$NODE25;
    }
    public static function PHP8_1(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$PHP8_1)) {
            self::$PHP8_1 = new SitesUpdateBuildRuntime('php-8.1');
        }
        return self::$PHP8_1;
    }
    public static function PHP8_2(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$PHP8_2)) {
            self::$PHP8_2 = new SitesUpdateBuildRuntime('php-8.2');
        }
        return self::$PHP8_2;
    }
    public static function PHP8_3(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$PHP8_3)) {
            self::$PHP8_3 = new SitesUpdateBuildRuntime('php-8.3');
        }
        return self::$PHP8_3;
    }
    public static function PHP8_4(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$PHP8_4)) {
            self::$PHP8_4 = new SitesUpdateBuildRuntime('php-8.4');
        }
        return self::$PHP8_4;
    }
    public static function RUBY3_1(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$RUBY3_1)) {
            self::$RUBY3_1 = new SitesUpdateBuildRuntime('ruby-3.1');
        }
        return self::$RUBY3_1;
    }
    public static function RUBY3_2(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$RUBY3_2)) {
            self::$RUBY3_2 = new SitesUpdateBuildRuntime('ruby-3.2');
        }
        return self::$RUBY3_2;
    }
    public static function RUBY3_3(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$RUBY3_3)) {
            self::$RUBY3_3 = new SitesUpdateBuildRuntime('ruby-3.3');
        }
        return self::$RUBY3_3;
    }
    public static function RUBY3_4(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$RUBY3_4)) {
            self::$RUBY3_4 = new SitesUpdateBuildRuntime('ruby-3.4');
        }
        return self::$RUBY3_4;
    }
    public static function RUBY4_0(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$RUBY4_0)) {
            self::$RUBY4_0 = new SitesUpdateBuildRuntime('ruby-4.0');
        }
        return self::$RUBY4_0;
    }
    public static function PYTHON3_9(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$PYTHON3_9)) {
            self::$PYTHON3_9 = new SitesUpdateBuildRuntime('python-3.9');
        }
        return self::$PYTHON3_9;
    }
    public static function PYTHON3_10(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$PYTHON3_10)) {
            self::$PYTHON3_10 = new SitesUpdateBuildRuntime('python-3.10');
        }
        return self::$PYTHON3_10;
    }
    public static function PYTHON3_11(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$PYTHON3_11)) {
            self::$PYTHON3_11 = new SitesUpdateBuildRuntime('python-3.11');
        }
        return self::$PYTHON3_11;
    }
    public static function PYTHON3_12(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$PYTHON3_12)) {
            self::$PYTHON3_12 = new SitesUpdateBuildRuntime('python-3.12');
        }
        return self::$PYTHON3_12;
    }
    public static function PYTHON3_13(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$PYTHON3_13)) {
            self::$PYTHON3_13 = new SitesUpdateBuildRuntime('python-3.13');
        }
        return self::$PYTHON3_13;
    }
    public static function PYTHON3_14(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$PYTHON3_14)) {
            self::$PYTHON3_14 = new SitesUpdateBuildRuntime('python-3.14');
        }
        return self::$PYTHON3_14;
    }
    public static function PYTHONML3_11(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$PYTHONML3_11)) {
            self::$PYTHONML3_11 = new SitesUpdateBuildRuntime('python-ml-3.11');
        }
        return self::$PYTHONML3_11;
    }
    public static function PYTHONML3_12(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$PYTHONML3_12)) {
            self::$PYTHONML3_12 = new SitesUpdateBuildRuntime('python-ml-3.12');
        }
        return self::$PYTHONML3_12;
    }
    public static function PYTHONML3_13(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$PYTHONML3_13)) {
            self::$PYTHONML3_13 = new SitesUpdateBuildRuntime('python-ml-3.13');
        }
        return self::$PYTHONML3_13;
    }
    public static function DENO1_46(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$DENO1_46)) {
            self::$DENO1_46 = new SitesUpdateBuildRuntime('deno-1.46');
        }
        return self::$DENO1_46;
    }
    public static function DENO2_0(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$DENO2_0)) {
            self::$DENO2_0 = new SitesUpdateBuildRuntime('deno-2.0');
        }
        return self::$DENO2_0;
    }
    public static function DENO2_5(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$DENO2_5)) {
            self::$DENO2_5 = new SitesUpdateBuildRuntime('deno-2.5');
        }
        return self::$DENO2_5;
    }
    public static function DENO2_6(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$DENO2_6)) {
            self::$DENO2_6 = new SitesUpdateBuildRuntime('deno-2.6');
        }
        return self::$DENO2_6;
    }
    public static function DART2_18(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$DART2_18)) {
            self::$DART2_18 = new SitesUpdateBuildRuntime('dart-2.18');
        }
        return self::$DART2_18;
    }
    public static function DART2_19(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$DART2_19)) {
            self::$DART2_19 = new SitesUpdateBuildRuntime('dart-2.19');
        }
        return self::$DART2_19;
    }
    public static function DART3_0(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$DART3_0)) {
            self::$DART3_0 = new SitesUpdateBuildRuntime('dart-3.0');
        }
        return self::$DART3_0;
    }
    public static function DART3_1(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$DART3_1)) {
            self::$DART3_1 = new SitesUpdateBuildRuntime('dart-3.1');
        }
        return self::$DART3_1;
    }
    public static function DART3_3(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$DART3_3)) {
            self::$DART3_3 = new SitesUpdateBuildRuntime('dart-3.3');
        }
        return self::$DART3_3;
    }
    public static function DART3_5(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$DART3_5)) {
            self::$DART3_5 = new SitesUpdateBuildRuntime('dart-3.5');
        }
        return self::$DART3_5;
    }
    public static function DART3_8(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$DART3_8)) {
            self::$DART3_8 = new SitesUpdateBuildRuntime('dart-3.8');
        }
        return self::$DART3_8;
    }
    public static function DART3_9(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$DART3_9)) {
            self::$DART3_9 = new SitesUpdateBuildRuntime('dart-3.9');
        }
        return self::$DART3_9;
    }
    public static function DART3_10(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$DART3_10)) {
            self::$DART3_10 = new SitesUpdateBuildRuntime('dart-3.10');
        }
        return self::$DART3_10;
    }
    public static function DOTNET8_0(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$DOTNET8_0)) {
            self::$DOTNET8_0 = new SitesUpdateBuildRuntime('dotnet-8.0');
        }
        return self::$DOTNET8_0;
    }
    public static function DOTNET10(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$DOTNET10)) {
            self::$DOTNET10 = new SitesUpdateBuildRuntime('dotnet-10');
        }
        return self::$DOTNET10;
    }
    public static function JAVA8_0(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$JAVA8_0)) {
            self::$JAVA8_0 = new SitesUpdateBuildRuntime('java-8.0');
        }
        return self::$JAVA8_0;
    }
    public static function JAVA11_0(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$JAVA11_0)) {
            self::$JAVA11_0 = new SitesUpdateBuildRuntime('java-11.0');
        }
        return self::$JAVA11_0;
    }
    public static function JAVA17_0(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$JAVA17_0)) {
            self::$JAVA17_0 = new SitesUpdateBuildRuntime('java-17.0');
        }
        return self::$JAVA17_0;
    }
    public static function JAVA21_0(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$JAVA21_0)) {
            self::$JAVA21_0 = new SitesUpdateBuildRuntime('java-21.0');
        }
        return self::$JAVA21_0;
    }
    public static function JAVA22(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$JAVA22)) {
            self::$JAVA22 = new SitesUpdateBuildRuntime('java-22');
        }
        return self::$JAVA22;
    }
    public static function JAVA25(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$JAVA25)) {
            self::$JAVA25 = new SitesUpdateBuildRuntime('java-25');
        }
        return self::$JAVA25;
    }
    public static function SWIFT5_8(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$SWIFT5_8)) {
            self::$SWIFT5_8 = new SitesUpdateBuildRuntime('swift-5.8');
        }
        return self::$SWIFT5_8;
    }
    public static function SWIFT5_9(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$SWIFT5_9)) {
            self::$SWIFT5_9 = new SitesUpdateBuildRuntime('swift-5.9');
        }
        return self::$SWIFT5_9;
    }
    public static function SWIFT5_10(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$SWIFT5_10)) {
            self::$SWIFT5_10 = new SitesUpdateBuildRuntime('swift-5.10');
        }
        return self::$SWIFT5_10;
    }
    public static function SWIFT6_2(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$SWIFT6_2)) {
            self::$SWIFT6_2 = new SitesUpdateBuildRuntime('swift-6.2');
        }
        return self::$SWIFT6_2;
    }
    public static function KOTLIN1_8(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$KOTLIN1_8)) {
            self::$KOTLIN1_8 = new SitesUpdateBuildRuntime('kotlin-1.8');
        }
        return self::$KOTLIN1_8;
    }
    public static function KOTLIN1_9(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$KOTLIN1_9)) {
            self::$KOTLIN1_9 = new SitesUpdateBuildRuntime('kotlin-1.9');
        }
        return self::$KOTLIN1_9;
    }
    public static function KOTLIN2_0(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$KOTLIN2_0)) {
            self::$KOTLIN2_0 = new SitesUpdateBuildRuntime('kotlin-2.0');
        }
        return self::$KOTLIN2_0;
    }
    public static function KOTLIN2_3(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$KOTLIN2_3)) {
            self::$KOTLIN2_3 = new SitesUpdateBuildRuntime('kotlin-2.3');
        }
        return self::$KOTLIN2_3;
    }
    public static function CPP17(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$CPP17)) {
            self::$CPP17 = new SitesUpdateBuildRuntime('cpp-17');
        }
        return self::$CPP17;
    }
    public static function CPP20(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$CPP20)) {
            self::$CPP20 = new SitesUpdateBuildRuntime('cpp-20');
        }
        return self::$CPP20;
    }
    public static function CPP23(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$CPP23)) {
            self::$CPP23 = new SitesUpdateBuildRuntime('cpp-23');
        }
        return self::$CPP23;
    }
    public static function BUN1_0(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$BUN1_0)) {
            self::$BUN1_0 = new SitesUpdateBuildRuntime('bun-1.0');
        }
        return self::$BUN1_0;
    }
    public static function BUN1_1(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$BUN1_1)) {
            self::$BUN1_1 = new SitesUpdateBuildRuntime('bun-1.1');
        }
        return self::$BUN1_1;
    }
    public static function BUN1_2(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$BUN1_2)) {
            self::$BUN1_2 = new SitesUpdateBuildRuntime('bun-1.2');
        }
        return self::$BUN1_2;
    }
    public static function BUN1_3(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$BUN1_3)) {
            self::$BUN1_3 = new SitesUpdateBuildRuntime('bun-1.3');
        }
        return self::$BUN1_3;
    }
    public static function GO1_23(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$GO1_23)) {
            self::$GO1_23 = new SitesUpdateBuildRuntime('go-1.23');
        }
        return self::$GO1_23;
    }
    public static function GO1_24(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$GO1_24)) {
            self::$GO1_24 = new SitesUpdateBuildRuntime('go-1.24');
        }
        return self::$GO1_24;
    }
    public static function GO1_25(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$GO1_25)) {
            self::$GO1_25 = new SitesUpdateBuildRuntime('go-1.25');
        }
        return self::$GO1_25;
    }
    public static function GO1_26(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$GO1_26)) {
            self::$GO1_26 = new SitesUpdateBuildRuntime('go-1.26');
        }
        return self::$GO1_26;
    }
    public static function STATIC1(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$STATIC1)) {
            self::$STATIC1 = new SitesUpdateBuildRuntime('static-1');
        }
        return self::$STATIC1;
    }
    public static function FLUTTER3_24(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$FLUTTER3_24)) {
            self::$FLUTTER3_24 = new SitesUpdateBuildRuntime('flutter-3.24');
        }
        return self::$FLUTTER3_24;
    }
    public static function FLUTTER3_27(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$FLUTTER3_27)) {
            self::$FLUTTER3_27 = new SitesUpdateBuildRuntime('flutter-3.27');
        }
        return self::$FLUTTER3_27;
    }
    public static function FLUTTER3_29(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$FLUTTER3_29)) {
            self::$FLUTTER3_29 = new SitesUpdateBuildRuntime('flutter-3.29');
        }
        return self::$FLUTTER3_29;
    }
    public static function FLUTTER3_32(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$FLUTTER3_32)) {
            self::$FLUTTER3_32 = new SitesUpdateBuildRuntime('flutter-3.32');
        }
        return self::$FLUTTER3_32;
    }
    public static function FLUTTER3_35(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$FLUTTER3_35)) {
            self::$FLUTTER3_35 = new SitesUpdateBuildRuntime('flutter-3.35');
        }
        return self::$FLUTTER3_35;
    }
    public static function FLUTTER3_38(): SitesUpdateBuildRuntime
    {
        if (!isset(self::$FLUTTER3_38)) {
            self::$FLUTTER3_38 = new SitesUpdateBuildRuntime('flutter-3.38');
        }
        return self::$FLUTTER3_38;
    }
}
