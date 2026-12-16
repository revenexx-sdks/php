<?php

namespace Revenexx;

/**
 * XML bodies in their schema's shape (OpenAPI's `xml` object): element and
 * attribute names, wrapped lists, namespaces and prefixes, text and CDATA
 * nodes. A shape is the JSON the generator wrote from the schema: a root
 * node and the components it references (`defs`).
 */
class Xml
{
    /** A value as an XML document in its schema's shape. */
    public static function encode(mixed $value, string $shape): string
    {
        [$root, $defs] = self::shape($shape);

        return '<?xml version="1.0" encoding="UTF-8"?>' . self::write($value, $root, (string) ($root['n'] ?? 'root'), $defs, true);
    }

    /**
     * An XML document read into its schema's shape: typed values, lists from
     * repeated or wrapped elements, attributes and text nodes. Elements match
     * by local name, whatever their prefix.
     */
    public static function decode(string $text, string $shape): mixed
    {
        [$root, $defs] = self::shape($shape);

        return self::read(self::parse($text), $root, $defs);
    }

    /**
     * A small, non-validating XML parser: elements, attributes, text, CDATA
     * and character references; the declaration, comments, processing
     * instructions and a DOCTYPE are skipped. Returns the document element.
     */
    public static function parse(string $text): \stdClass
    {
        $doc = self::element('');
        $stack = [$doc];
        $i = 0;
        $length = \strlen($text);
        while ($i < $length) {
            $top = $stack[\count($stack) - 1];
            $lt = \strpos($text, '<', $i);
            if ($lt === false) {
                $top->text .= self::unescape(\substr($text, $i));
                break;
            }
            $top->text .= self::unescape(\substr($text, $i, $lt - $i));
            foreach (['<!--' => '-->', '<![CDATA[' => ']]>', '<?' => '?>'] as $open => $close) {
                if (\substr($text, $lt, \strlen($open)) === $open) {
                    $end = \strpos($text, $close, $lt + \strlen($open));
                    if ($open === '<![CDATA[') {
                        $top->text .= \substr($text, $lt + \strlen($open), ($end === false ? $length : $end) - $lt - \strlen($open));
                    }
                    $i = $end === false ? $length : $end + \strlen($close);
                    continue 2;
                }
            }
            if (\substr($text, $lt, 2) === '<!') {
                // A DOCTYPE, with an internal subset in brackets when it has one.
                $bracket = \strpos($text, '[', $lt);
                $close = \strpos($text, '>', $lt);
                if ($close === false) {
                    break;
                }
                $subset = $bracket !== false && $bracket < $close ? \strpos($text, ']>', $bracket) : null;
                if ($subset === false) {
                    break;
                }
                $i = $subset === null ? $close + 1 : $subset + 2;
                continue;
            }
            $end = $lt + 1;
            $quote = '';
            while ($end < $length && ($quote !== '' || $text[$end] !== '>')) {
                if ($quote === '' && ($text[$end] === '"' || $text[$end] === "'")) {
                    $quote = $text[$end];
                } elseif ($text[$end] === $quote) {
                    $quote = '';
                }
                $end++;
            }
            $tag = \substr($text, $lt + 1, $end - $lt - 1);
            $i = $end + 1;
            if (\str_starts_with($tag, '/')) {
                if (\count($stack) > 1) {
                    \array_pop($stack);
                }
                continue;
            }
            $closed = \str_ends_with($tag, '/');
            $body = $closed ? \substr($tag, 0, -1) : $tag;
            $name = \preg_match('~^[^\s/>]+~', $body, $match) === 1 ? $match[0] : '';
            $el = self::element($name);
            \preg_match_all('~([^\s=]+)\s*=\s*(?:"([^"]*)"|\'([^\']*)\')~', \substr($body, \strlen($name)), $attributes, PREG_SET_ORDER);
            foreach ($attributes as $attribute) {
                $el->attrs[$attribute[1]] = self::unescape(isset($attribute[3]) ? $attribute[3] : $attribute[2]);
            }
            $top->children[] = $el;
            if (!$closed) {
                $stack[] = $el;
            }
        }

        return $doc->children[0] ?? $doc;
    }

    /** @return array{0: array<string, mixed>, 1: array<string, mixed>} */
    private static function shape(string $shape): array
    {
        $decoded = \json_decode($shape, true);
        $decoded = \is_array($decoded) ? $decoded : [];

        return [\is_array($decoded['root'] ?? null) ? $decoded['root'] : [], \is_array($decoded['defs'] ?? null) ? $decoded['defs'] : []];
    }

    /**
     * @param array<string, mixed> $node
     * @param array<string, mixed> $defs
     * @return array<string, mixed>
     */
    private static function resolve(array $node, array $defs): array
    {
        if (!isset($node['ref'])) {
            return $node;
        }
        $ref = (string) $node['ref'];
        unset($node['ref']);

        return $node + (\is_array($defs[$ref] ?? null) ? $defs[$ref] : []);
    }

    private static function element(string $name): \stdClass
    {
        return (object) ['name' => $name, 'attrs' => [], 'children' => [], 'text' => ''];
    }

    private static function unescape(string $text): string
    {
        return \html_entity_decode($text, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    private static function esc(string $text): string
    {
        return \htmlspecialchars($text, ENT_COMPAT | ENT_XML1, 'UTF-8');
    }

    private static function scalar(mixed $value): string
    {
        if ($value instanceof \BackedEnum) {
            $value = $value->value;
        }
        if ($value === null) {
            return '';
        }
        if (\is_bool($value)) {
            return $value ? 'true' : 'false';
        }
        if (\is_array($value) || \is_object($value)) {
            return (string) \json_encode($value);
        }

        return (string) $value;
    }

    /** @param array<string, mixed> $node */
    private static function qname(array $node, string $name): string
    {
        return (isset($node['p']) ? $node['p'] . ':' : '') . ($node['n'] ?? $name);
    }

    /** @param array<string, mixed> $node */
    private static function xmlns(array $node): string
    {
        return isset($node['ns']) ? ' xmlns' . (isset($node['p']) ? ':' . $node['p'] : '') . '="' . self::esc((string) $node['ns']) . '"' : '';
    }

    private static function cdata(string $text): string
    {
        return '<![CDATA[' . \str_replace(']]>', ']]]]><![CDATA[>', $text) . ']]>';
    }

    /**
     * @param array<string, mixed> $raw
     * @param array<string, mixed> $defs
     */
    private static function write(mixed $value, array $raw, string $name, array $defs, bool $top = false): string
    {
        $node = self::resolve($raw, $defs);
        // A model writes its fields (its properties are not public).
        if (\is_object($value) && !$value instanceof \JsonSerializable && \method_exists($value, 'toArray')) {
            $value = $value->toArray();
        }
        if ($value instanceof \JsonSerializable) {
            $value = $value->jsonSerialize();
        }
        $type = $node['t'] ?? 'any';
        if ($type === 'array' || (\is_array($value) && $value !== [] && Client::isList($value))) {
            $list = \is_array($value) ? \array_values($value) : [$value];
            $item = \is_array($node['items'] ?? null) ? $node['items'] : ['t' => 'any'];
            // A list is a run of item elements; wrapped, inside one element
            // named like the list (a document always has one root).
            if (!empty($node['w']) || ($node['k'] ?? null) === 'element' || $top) {
                $own = (string) ($node['n'] ?? $name);
                $tag = self::qname($node, $own);

                return '<' . $tag . self::xmlns($node) . '>' . \implode('', \array_map(fn ($x) => self::write($x, $item, $own, $defs), $list)) . '</' . $tag . '>';
            }

            return \implode('', \array_map(fn ($x) => self::write($x, $item, $name, $defs), $list));
        }
        $tag = self::qname($node, $name);
        if ((\is_array($value) || (\is_object($value) && !$value instanceof \UnitEnum)) && ($type === 'object' || $type === 'any')) {
            [$attrs, $body] = self::inner((array) $value, $node, $defs);

            return '<' . $tag . self::xmlns($node) . $attrs . '>' . $body . '</' . $tag . '>';
        }
        $text = ($node['k'] ?? null) === 'cdata' ? self::cdata(self::scalar($value)) : self::esc(self::scalar($value));

        return '<' . $tag . self::xmlns($node) . '>' . $text . '</' . $tag . '>';
    }

    /**
     * An object's attributes and content; a `none` property adds its own here.
     *
     * @param array<array-key, mixed> $value
     * @param array<string, mixed> $node
     * @param array<string, mixed> $defs
     * @return array{0: string, 1: string}
     */
    /**
     * @param array<string, string> $declared prefixes bound on the element so far
     */
    private static function inner(array $value, array $node, array $defs, array &$declared = []): array
    {
        $attrs = '';
        $body = '';
        $props = \is_array($node['props'] ?? null) ? $node['props'] : [];
        foreach ($props as $key => $raw) {
            $key = (string) $key;
            $item = $value[$key] ?? null;
            if ($item === null || !\is_array($raw)) {
                continue;
            }
            $prop = self::resolve($raw, $defs);
            $kind = $prop['k'] ?? null;
            if ($kind === 'attribute') {
                $text = \is_array($item) ? \implode(' ', \array_map(fn ($x) => self::scalar($x), $item)) : self::scalar($item);
                // A namespaced attribute needs a prefix bound on its element.
                $name = self::qname($prop, $key);
                if (\is_string($prop['ns'] ?? null) && $prop['ns'] !== '') {
                    $prefix = \is_string($prop['p'] ?? null) && $prop['p'] !== '' ? $prop['p'] : 'ns';
                    while (($declared[$prefix] ?? (($node['p'] ?? null) === $prefix ? ($node['ns'] ?? null) : null) ?? $prop['ns']) !== $prop['ns']) {
                        $prefix .= '1';
                    }
                    if (!isset($declared[$prefix]) && !(($node['p'] ?? null) === $prefix && ($node['ns'] ?? null) === $prop['ns'])) {
                        $attrs .= ' xmlns:' . $prefix . '="' . self::esc($prop['ns']) . '"';
                    }
                    $declared[$prefix] = $prop['ns'];
                    $name = $prefix . ':' . ($prop['n'] ?? $key);
                }
                $attrs .= ' ' . $name . '="' . self::esc($text) . '"';
            } elseif ($kind === 'text') {
                $body .= self::esc(self::scalar($item));
            } elseif ($kind === 'cdata') {
                $body .= self::cdata(self::scalar($item));
            } elseif ($kind === 'none' && ($prop['t'] ?? null) !== 'array' && (\is_array($item) || \is_object($item))) {
                [$a, $b] = self::inner((array) $item, $prop, $defs, $declared);
                $attrs .= $a;
                $body .= $b;
            } else {
                $body .= self::write($item, $raw, $key, $defs);
            }
        }
        if (!isset($node['props']) || !empty($node['ap'])) {
            foreach ($value as $key => $item) {
                if (!\array_key_exists($key, $props)) {
                    $body .= self::write($item, ['t' => 'any'], (string) $key, $defs);
                }
            }
        }

        return [$attrs, $body];
    }

    private static function local(string $name): string
    {
        $colon = \strpos($name, ':');

        return $colon === false ? $name : \substr($name, $colon + 1);
    }

    /** @return array<int, \stdClass> */
    private static function named(\stdClass $el, string $name): array
    {
        return \array_values(\array_filter($el->children, fn ($c) => self::local($c->name) === self::local($name)));
    }

    /** @param array<string, mixed> $node */
    private static function coerce(string $text, array $node): mixed
    {
        $type = $node['t'] ?? 'any';
        $trimmed = \trim($text);
        if ($type === 'integer' || $type === 'number') {
            if ($trimmed === '') {
                return null;
            }
            if (!\is_numeric($trimmed)) {
                return $text;
            }

            return $type === 'integer' && \preg_match('/^-?\d+$/', $trimmed) === 1 ? (int) $trimmed : (float) $trimmed;
        }
        if ($type === 'boolean') {
            return $trimmed === 'true' || $trimmed === '1';
        }

        return $text;
    }

    private static function generic(\stdClass $el): mixed
    {
        $attrs = \array_filter($el->attrs, fn ($k) => $k !== 'xmlns' && !\str_starts_with((string) $k, 'xmlns:'), ARRAY_FILTER_USE_KEY);
        if ($el->children === [] && $attrs === []) {
            return $el->text;
        }
        $out = [];
        foreach ($attrs as $k => $v) {
            $out[self::local((string) $k)] = $v;
        }
        // Attributes and text: the text is kept under `#text`.
        if ($el->children === [] && \trim((string) $el->text) !== '') {
            $out['#text'] = $el->text;
        }
        foreach ($el->children as $child) {
            $k = self::local($child->name);
            $v = self::generic($child);
            if (\array_key_exists($k, $out)) {
                $out[$k] = \is_array($out[$k]) && Client::isList($out[$k]) ? [...$out[$k], $v] : [$out[$k], $v];
            } else {
                $out[$k] = $v;
            }
        }

        return $out;
    }

    /**
     * @param array<string, mixed> $node
     * @param array<string, mixed> $defs
     * @param array<string, mixed> $out
     */
    private static function fill(\stdClass $el, array $node, array $defs, array &$out): void
    {
        foreach (\is_array($node['props'] ?? null) ? $node['props'] : [] as $key => $raw) {
            $key = (string) $key;
            if (!\is_array($raw)) {
                continue;
            }
            $prop = self::resolve($raw, $defs);
            $name = (string) ($prop['n'] ?? $key);
            $kind = $prop['k'] ?? null;
            $type = $prop['t'] ?? 'any';
            if ($kind === 'attribute') {
                foreach ($el->attrs as $attr => $text) {
                    if (self::local((string) $attr) === self::local($name)) {
                        $item = self::resolve(\is_array($prop['items'] ?? null) ? $prop['items'] : ['t' => 'string'], $defs);
                        $out[$key] = $type === 'array'
                            ? \array_map(fn ($x) => self::coerce($x, $item), \array_values(\array_filter(\preg_split('/\s+/', $text) ?: [], fn ($x) => $x !== '')))
                            : self::coerce($text, $prop);
                        break;
                    }
                }
            } elseif ($kind === 'text' || $kind === 'cdata') {
                $out[$key] = self::coerce($el->text, $prop);
            } elseif ($type === 'array') {
                $item = \is_array($prop['items'] ?? null) ? $prop['items'] : ['t' => 'any'];
                $wrapped = !empty($prop['w']) || $kind === 'element';
                $holder = $wrapped ? (self::named($el, $name)[0] ?? null) : $el;
                $itemName = (string) (self::resolve($item, $defs)['n'] ?? ($wrapped ? $name : $key));
                $items = $holder === null ? [] : self::named($holder, $itemName);
                if ($wrapped ? $holder !== null : $items !== []) {
                    $out[$key] = \array_map(fn ($c) => self::read($c, $item, $defs), $items);
                }
            } elseif ($kind === 'none' && $type === 'object') {
                $inner = [];
                self::fill($el, $prop, $defs, $inner);
                $out[$key] = $inner;
            } else {
                $child = self::named($el, $name)[0] ?? null;
                if ($child !== null) {
                    $out[$key] = self::read($child, $raw, $defs);
                }
            }
        }
    }

    /**
     * @param array<string, mixed> $raw
     * @param array<string, mixed> $defs
     */
    private static function read(\stdClass $el, array $raw, array $defs): mixed
    {
        $node = self::resolve($raw, $defs);
        $type = $node['t'] ?? 'any';
        if ($type === 'array') {
            $item = \is_array($node['items'] ?? null) ? $node['items'] : ['t' => 'any'];
            $itemName = self::resolve($item, $defs)['n'] ?? null;
            $children = $itemName !== null ? self::named($el, (string) $itemName) : $el->children;

            return \array_map(fn ($c) => self::read($c, $item, $defs), $children);
        }
        if ($type === 'object' && isset($node['props'])) {
            $out = [];
            self::fill($el, $node, $defs, $out);
            if (!empty($node['ap'])) {
                foreach ($el->children as $child) {
                    $k = self::local($child->name);
                    if (!\array_key_exists($k, \is_array($node['props']) ? $node['props'] : []) && !\array_key_exists($k, $out)) {
                        $out[$k] = self::generic($child);
                    }
                }
            }

            return $out;
        }
        if ($type === 'object' || $type === 'any') {
            return self::generic($el);
        }

        return self::coerce($el->text, $node);
    }
}
