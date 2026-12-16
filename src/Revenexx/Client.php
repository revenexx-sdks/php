<?php

namespace Revenexx;

class Client
{
    public const METHOD_GET = 'GET';
    public const METHOD_POST = 'POST';
    public const METHOD_PUT = 'PUT';
    public const METHOD_PATCH = 'PATCH';
    public const METHOD_DELETE = 'DELETE';
    public const METHOD_HEAD = 'HEAD';
    public const METHOD_OPTIONS = 'OPTIONS';
    public const METHOD_CONNECT = 'CONNECT';
    public const METHOD_TRACE = 'TRACE';

    public const CHUNK_SIZE = 5 * 1024 * 1024;

    /**
     * Is Self Signed Certificates Allowed?
     *
     * @var bool
     */
    protected bool $selfSigned = false;

    /**
     * Service host name
     *
     * @var string
     */
    protected string $endpoint = 'https://api.revenexx.com';

    /**
     * Global Headers
     *
     * @var array
     */
    protected array $headers = [
        'content-type' => '',
        'user-agent' => 'RevenexxPHPSDK/0.12.0 ()',
        'x-sdk-name' => 'Revenexx PHP',
        'x-sdk-platform' => '',
        'x-sdk-language' => 'php',
        'x-sdk-version' => '0.12.0',
    ];

    /**
     * Query parameters sent with every request (API keys passed in the query).
     *
     * @var array<string, string>
     */
    protected array $query = [];

    /**
     * Cookies sent with every request (API keys passed as a cookie).
     *
     * @var array<string, string>
     */
    protected array $cookies = [];

    /**
     * Headers that carry credentials (set by the security scheme setters),
     * left out of operations that take none.
     *
     * @var array<string, true>
     */
    protected array $credentialHeaders = [];

    /** `user:password` for HTTP Digest. */
    protected ?string $digest = null;

    /**
     * Status and headers of the last response.
     *
     * @var array{status: int, headers: array<string, string>}
     */
    protected array $lastResponse = ['status' => 0, 'headers' => []];

    /**
     * Status and headers of the last response (rate limits, ETags, request
     * ids); header names are lower-case.
     *
     * @return array{status: int, headers: array<string, string>}
     */
    public function getLastResponse(): array
    {
        return $this->lastResponse;
    }

    /**
     * Timeout in seconds
     *
     * @var int|null
     */
    protected ?int $timeout = null;

    /**
     * Connect timeout in seconds
     *
     * @var int|null
     */
    protected ?int $connectTimeout = null;

    /**
     * Client constructor.
     */
    public function __construct()
    {
    }

    /**
     * Set ApiKeyAuth
     *
     * A gateway-managed scoped API key (rvxk_…).
     *
     * @param string $value
     *
     * @return Client
     */
    public function setApiKeyAuth(string $value): Client
    {
        $this->addHeader('X-Revenexx-Api-Key', $value);
        $this->credentialHeaders[\strtolower('X-Revenexx-Api-Key')] = true;

        return $this;
    }

    /**
     * Set BearerAuth
     *
     * A Zitadel-issued JWT (Cockpit / interactive callers).
     *
     * @param string $value
     *
     * @return Client
     */
    public function setBearerAuth(string $value): Client
    {
        // Sent as-is: the token is issued by the identity provider, never
        // minted here. Accepts both "eyJ..." and "Bearer eyJ...".
        $this->addHeader('Authorization', \str_starts_with(\strtolower($value), 'bearer ') ? $value : 'Bearer ' . $value);
        $this->credentialHeaders[\strtolower('Authorization')] = true;

        return $this;
    }

    /**
     * Set Tenant
     *
     * The tenant slug your requests are scoped to, sent as the
     * X-Revenexx-Tenant header on every request.
     *
     * @param string $value
     *
     * @return Client
     */
    public function setTenant(string $value): Client
    {
        $this->addHeader('X-Revenexx-Tenant', $value);

        return $this;
    }

    /**
     * Set Market
     *
     * The active market slug to scope requests to, sent as the
     * X-Revenexx-Market header. Optional — omit it to see only global rows.
     *
     * @param string $value
     *
     * @return Client
     */
    public function setMarket(string $value): Client
    {
        $this->addHeader('X-Revenexx-Market', $value);

        return $this;
    }

    /**
     * Set Client Id
     *
     * The id of the public client the app is, e.g. `sales-companion`, sent
     * as the X-Revenexx-Client header. The calls that need it (device
     * registration) read it from here rather than taking it per call.
     *
     * @param string $value
     *
     * @return Client
     */
    public function setClientId(string $value): Client
    {
        $this->addHeader('X-Revenexx-Client', $value);

        return $this;
    }

    /***
     * @param bool $status
     * @return $this
     */
    public function setSelfSigned(bool $status = true): Client
    {
        $this->selfSigned = $status;

        return $this;
    }

    /***
     * @param $endpoint
     * @return $this
     */
    public function setEndpoint(string $endpoint): Client
    {
        if (!str_starts_with($endpoint, 'http://') && !str_starts_with($endpoint, 'https://')) {
            throw new RevenexxException("Invalid endpoint URL: $endpoint");
        }

        $this->endpoint = $endpoint;
        return $this;
    }

    /**
     * Set Timeout
     *
     * @param int $timeout Timeout in seconds
     * @return Client
     */
    public function setTimeout(int $timeout): Client
    {
        $this->timeout = $timeout;
        return $this;
    }

    /**
     * Set Connect Timeout
     *
     * @param int $connectTimeout Connect timeout in seconds
     * @return Client
     */
    public function setConnectTimeout(int $connectTimeout): Client
    {
        $this->connectTimeout = $connectTimeout;
        return $this;
    }

    /**
     * @param $key
     * @param $value
     */
    public function addHeader(string $key, string $value): Client
    {
        $this->headers[strtolower($key)] = $value;

        return $this;
    }

    /**
     * Call
     *
     * Make an API call. `$query` holds the query parameters as `[name, value]`
     * pairs, already serialized; `$params` is the body: the fields of a JSON,
     * form or multipart body, or with `$wholeBody` the body itself (a JSON
     * value, text, or an InputFile / string of raw bytes). `$responseType`
     * `text` and `binary` return the body unparsed.
     *
     * @param string $method
     * @param string $path
     * @param array $headers
     * @param mixed $params
     * @param string|null $responseType
     * @param array<int, array{0: string, 1: string, 2?: bool}> $query
     * @param bool $wholeBody
     * @return array|string
     * @throws RevenexxException
     */
    public function call(
        string $method,
        string $path = '',
        array $headers = [],
        mixed $params = [],
        ?string $responseType = null,
        array $query = [],
        bool $wholeBody = false,
        ?callable $onItem = null
    ) {
        $headers = array_merge($this->headers, array_change_key_case($headers, CASE_LOWER));

        foreach ($this->query as $name => $value) {
            $query[] = [$name, $value];
        }
        if ($this->cookies !== []) {
            $cookies = [];
            foreach ($this->cookies as $name => $value) {
                $cookies[] = $name . '=' . \rawurlencode($value);
            }
            $headers['cookie'] = \implode('; ', \array_filter([$headers['cookie'] ?? '', ...$cookies]));
        }

        // A parameter with `allowReserved` (a third element) keeps the RFC
        // 3986 reserved characters as they are.
        $reserved = ['%3A' => ':', '%2F' => '/', '%3F' => '?', '%23' => '#', '%5B' => '[', '%5D' => ']', '%40' => '@', '%21' => '!', '%24' => '$', '%26' => '&', '%27' => "'", '%28' => '(', '%29' => ')', '%2A' => '*', '%2B' => '+', '%2C' => ',', '%3B' => ';', '%3D' => '='];
        $queryString = \implode('&', \array_map(fn ($pair) => \rawurlencode((string) $pair[0]) . '=' . (!empty($pair[2]) ? \strtr(\rawurlencode((string) $pair[1]), $reserved) : \rawurlencode((string) $pair[1])), $query));
        if (($method == self::METHOD_GET || $method == self::METHOD_HEAD) && \is_array($params) && !empty($params)) {
            $queryString .= ($queryString === '' ? '' : '&') . http_build_query($this->prepareQuery($params));
        }

        // An operation with its own server passes an absolute URL.
        $base = \preg_match('~^[a-z][a-z0-9+.-]*://~i', $path) === 1 ? $path : $this->endpoint . $path;
        $ch = curl_init($base . ($queryString !== '' ? '?' . $queryString : ''));
        $responseHeaders = [];

        $contentType = \strtolower(\trim(\explode(';', (string) ($headers['content-type'] ?? ''))[0]));
        $body = null;

        if ($method != self::METHOD_GET && $method != self::METHOD_HEAD) {
            if (\preg_match('~^application/(jsonl|x-ndjson|x-jsonlines|jsonlines|json-seq)$|\+(jsonl|json-seq)$~', $contentType) === 1) {
                // One JSON value per line (a JSON text sequence starts each with RS).
                $prefix = \str_ends_with($contentType, 'json-seq') ? "\x1e" : '';
                $items = \is_array($params) && self::isList($params) ? $params : [$params];
                $body = \implode("\n", \array_map(fn ($item) => $prefix . self::encodeJson($this->prepareParams($item)), $items)) . "\n";
            } elseif ($contentType === 'application/json' || \str_ends_with($contentType, '+json') || \str_ends_with($contentType, '/json')) {
                $body = ($params === [] && !$wholeBody) ? '{}' : self::encodeJson($this->prepareParams($params));
            } elseif ($contentType === 'multipart/form-data') {
                $boundary = '----revenexx' . \bin2hex(\random_bytes(12));
                $body = $this->multipartBody(\is_array($params) ? $params : [], $boundary);
                $headers['content-type'] = 'multipart/form-data; boundary=' . $boundary;
            } elseif ($contentType === 'application/x-www-form-urlencoded') {
                $pairs = [];
                foreach ((\is_array($params) ? $params : []) as $name => $value) {
                    if ($value instanceof \stdClass && isset($value->formField)) {
                        self::appendQuery($pairs, (string) $name, $value->value, $value->style, $value->explode);
                    } else {
                        self::appendQuery($pairs, (string) $name, $value);
                    }
                }
                $body = \implode('&', \array_map(fn ($pair) => \rawurlencode($pair[0]) . '=' . \rawurlencode($pair[1]), $pairs));
            } elseif (\str_starts_with($contentType, 'text/') || \str_ends_with($contentType, '+xml') || $contentType === 'application/xml') {
                $body = self::scalar($params);
            } elseif ($contentType !== '') {
                // Raw bytes: an InputFile (whose MIME type, when it has one,
                // is the Content-Type) or a string.
                if ($params instanceof InputFile) {
                    $body = $params->getPath() !== null ? self::openFile($params->getPath()) : (string) $params->getData();
                    if ($params->getMimeType()) {
                        $headers['content-type'] = $params->getMimeType();
                    }
                } else {
                    $body = self::scalar($params);
                }
            }
        }

        $headerLines = [];
        foreach ($headers as $i => $header) {
            $headerLines[] = $i . ':' . $header;
        }

        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        if ($method == self::METHOD_HEAD) {
            curl_setopt($ch, CURLOPT_NOBODY, true);
        }
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERAGENT, php_uname('s') . '-' . php_uname('r') . ':php-' . phpversion());
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headerLines);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, $responseType !== 'location');
        curl_setopt($ch, CURLOPT_HEADERFUNCTION, function ($curl, $header) use (&$responseHeaders) {
            $len = strlen($header);
            $header = explode(':', strtolower($header), 2);

            if (count($header) < 2) { // ignore invalid headers
                return $len;
            }

            $responseHeaders[strtolower(trim($header[0]))] = trim($header[1]);

            return $len;
        });

        if (\is_resource($body)) {
            // A file or a multipart body, streamed from disk: never held in memory.
            $size = (int) (\fstat($body)['size'] ?? 0);
            \rewind($body);
            curl_setopt($ch, CURLOPT_UPLOAD, true);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
            curl_setopt($ch, CURLOPT_INFILE, $body);
            curl_setopt($ch, CURLOPT_INFILESIZE, $size);
            $headerLines[] = 'Expect:';
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headerLines);
            // curl cannot rewind a PHP stream, so a redirect is followed
            // below, where the body can be sent again.
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
        } elseif ($body !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        }

        if ($this->digest !== null) {
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_DIGEST);
            curl_setopt($ch, CURLOPT_USERPWD, $this->digest);
        }

        // Allow self signed certificates
        if ($this->selfSigned) {
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        }

        // Set timeout if configured
        if ($this->timeout !== null) {
            curl_setopt($ch, CURLOPT_TIMEOUT, $this->timeout);
        }

        // Set connect timeout if configured
        if ($this->connectTimeout !== null) {
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $this->connectTimeout);
        }

        // A streamed response (`sse`, `jsonl`) is parsed as it arrives: each
        // item goes to $onItem, or is collected and returned as a list.
        $stream = null;
        if ($responseType === 'sse' || $responseType === 'jsonl') {
            $stream = new StreamParser($responseType, $onItem);
            curl_setopt($ch, CURLOPT_WRITEFUNCTION, function ($ch, string $chunk) use ($stream, $body, &$responseHeaders): int {
                if (\is_resource($body) && isset($responseHeaders['location']) && \in_array((int) curl_getinfo($ch, CURLINFO_HTTP_CODE), [301, 302, 303, 307, 308], true)) {
                    return \strlen($chunk); // the body of a redirect followed below
                }
                $stream->write($chunk, (int) curl_getinfo($ch, CURLINFO_HTTP_CODE) >= 400);
                return \strlen($chunk);
            });
        }

        $responseBody   = curl_exec($ch);
        // A streamed upload follows its redirects here: 307/308 (and 301/302
        // for anything but POST) send the method and the body again, 303 and
        // a POST's 301/302 continue as a GET, which curl then follows itself.
        for ($hops = 0; \is_resource($body) && $responseType !== 'location'; $hops++) {
            $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $next = (string) curl_getinfo($ch, CURLINFO_REDIRECT_URL);
            if ($next === '' || curl_errno($ch) !== 0 || !\in_array($status, [301, 302, 303, 307, 308], true)) {
                break;
            }
            // Only http(s), as curl's own redirect handling: a file:// target
            // would have the upload written over a local file.
            // Same origin only: the headers set on this handle carry the
            // credentials (API key, Authorization, Cookie), and a redirect to
            // another scheme, host or port would send them there with the file.
            if (\preg_match('~^https?://~i', $next) !== 1 || $hops >= 20 || self::origin($next) !== self::origin((string) curl_getinfo($ch, CURLINFO_EFFECTIVE_URL))) {
                throw new RevenexxException($hops >= 20 ? 'Too many redirects' : 'Refusing to follow a redirect to ' . $next, $status, 'redirect_refused');
            }
            curl_setopt($ch, CURLOPT_URL, $next);
            $responseHeaders = [];
            if ($status === 303 || ($status < 307 && $method === self::METHOD_POST)) {
                curl_setopt($ch, CURLOPT_UPLOAD, false);
                curl_setopt($ch, CURLOPT_HTTPGET, true);
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, self::METHOD_GET);
                curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
                $responseBody = curl_exec($ch);
                break;
            }
            \rewind($body);
            $responseBody = curl_exec($ch);
        }
        if ($stream !== null) {
            $responseBody = $stream->error ?? true;
        }
        $contentType    = $responseHeaders['content-type'] ?? '';
        $responseStatus = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $this->lastResponse = ['status' => (int) $responseStatus, 'headers' => $responseHeaders];

        $warnings = $responseHeaders['x-revenexx-warning'] ?? '';
        if ($warnings) {
            foreach (explode(';', $warnings) as $warning) {
                \trigger_error($warning, E_USER_WARNING);
            }
        }

        $isJson = \preg_match('~[/+]json\b~i', $contentType) === 1;
        $raw = $responseStatus < 400 && ($responseType === 'text' || $responseType === 'binary');
        if (\is_string($responseBody) && $isJson && !$raw) {
            $responseBody = $responseBody === '' ? '' : json_decode($responseBody, true, 512, JSON_BIGINT_AS_STRING);
        }

        if (curl_errno($ch)) {
            throw new RevenexxException(curl_error($ch), $responseStatus, \is_array($responseBody) ? ($responseBody['type'] ?? '') : '', \is_string($responseBody) ? $responseBody : null);
        }

        // No curl_close(): the handle is freed with $ch (PHP 8.0+), and the call
        // is deprecated since PHP 8.5.

        if ($responseStatus >= 400) {
            if (is_array($responseBody)) {
                // `error` / `message` may be a string or an object carrying one; RFC 7807 uses detail / title.
                $message = '';
                foreach (['error', 'message', 'detail', 'title'] as $field) {
                    $value = $responseBody[$field] ?? null;
                    $value = \is_array($value) ? ($value['message'] ?? null) : $value;
                    if (\is_string($value)) {
                        $message = $value;
                        break;
                    }
                }
                throw new RevenexxException($message, $responseStatus, \is_string($responseBody['type'] ?? null) ? $responseBody['type'] : '', (string) json_encode($responseBody));
            } else {
                $text = \is_string($responseBody) ? $responseBody : '';
                throw new RevenexxException($text, $responseStatus, '', $text);
            }
        }

        if ($responseType === 'location') {
            return $responseHeaders['location'];
        }

        if ($stream !== null) {
            return $stream->finish();
        }

        return $responseBody;
    }

    /**
     * A value as one query, header or form value: booleans as `true`/`false`,
     * enums as their value, arrays and objects as JSON.
     */
    public static function scalar(mixed $value): string
    {
        if ($value === null) {
            return '';
        }
        if (\is_bool($value)) {
            return $value ? 'true' : 'false';
        }
        if ($value instanceof \JsonSerializable) {
            $value = $value->jsonSerialize();
            return \is_scalar($value) || $value === null ? self::scalar($value) : (string) json_encode($value);
        }
        if (\is_object($value) && \method_exists($value, 'toArray')) {
            return (string) json_encode($value->toArray());
        }
        if ($value instanceof \Stringable) {
            return (string) $value;
        }
        if (\is_array($value) || \is_object($value)) {
            return (string) json_encode($value);
        }

        return (string) $value;
    }

    /**
     * Adds a query parameter as the OpenAPI document serializes it (`style`,
     * `explode`): `form` (the default) repeats an exploded list (`a=1&a=2`)
     * and spreads an exploded map (`x=1&y=2`), unexploded they become one
     * comma-separated value; `spaceDelimited` and `pipeDelimited` join lists;
     * `deepObject` writes `a[x]=1`. `$json` sends the value as JSON.
     *
     * @param array<int, array{0: string, 1: string, 2?: bool}> $query
     */
    /**
     * Scheme, host and port of a URL, the port defaulted by the scheme, so
     * `https://a` and `https://a:443` are one origin.
     */
    private static function origin(string $url): string
    {
        $parts = \parse_url($url);
        $scheme = \strtolower((string) ($parts['scheme'] ?? ''));
        $port = $parts['port'] ?? ($scheme === 'https' ? 443 : ($scheme === 'http' ? 80 : 0));

        return $scheme . '://' . \strtolower((string) ($parts['host'] ?? '')) . ':' . $port;
    }

    /**
     * JSON for a request body. A value JSON cannot hold (invalid UTF-8, NAN,
     * INF) throws instead of sending an empty body.
     */
    private static function encodeJson(mixed $value): string
    {
        $json = \json_encode($value);
        if ($json === false) {
            throw new RevenexxException('The request body cannot be encoded as JSON: ' . \json_last_error_msg(), 0, 'invalid_body', '');
        }

        return $json;
    }

    public static function appendQuery(array &$query, string $name, mixed $value, string $style = 'form', bool $explode = true, bool $json = false, bool $reserved = false): void
    {
        if ($value === null) {
            // Only a JSON-serialised parameter can say null (`name=null`);
            // any other style has no spelling for it and omits the pair.
            if ($json) {
                $query[] = [$name, 'null'];
            }
            return;
        }
        if ($reserved) {
            $pairs = [];
            self::appendQuery($pairs, $name, $value, $style, $explode, $json);
            foreach ($pairs as $pair) {
                $query[] = [$pair[0], $pair[1], true];
            }
            return;
        }
        if ($value instanceof \JsonSerializable && !$json) {
            $value = $value->jsonSerialize();
        } elseif (\is_object($value) && \method_exists($value, 'toArray')) {
            $value = $value->toArray();
        }
        if ($json) {
            $query[] = [$name, (string) json_encode($value instanceof \JsonSerializable ? $value->jsonSerialize() : $value)];
            return;
        }
        if (\is_array($value) && self::isList($value)) {
            if ($style === 'form' && $explode) {
                foreach ($value as $item) {
                    $query[] = [$name, self::scalar($item)];
                }
                return;
            }
            $separator = $style === 'spaceDelimited' ? ' ' : ($style === 'pipeDelimited' ? '|' : ($style === 'tabDelimited' ? "\t" : ','));
            $query[] = [$name, \implode($separator, \array_map([self::class, 'scalar'], $value))];
            return;
        }
        if (\is_array($value)) {
            if ($style === 'deepObject') {
                foreach ($value as $key => $item) {
                    $query[] = [$name . '[' . $key . ']', self::scalar($item)];
                }
                return;
            }
            if ($explode) {
                foreach ($value as $key => $item) {
                    $query[] = [(string) $key, self::scalar($item)];
                }
                return;
            }
            $parts = [];
            foreach ($value as $key => $item) {
                $parts[] = $key . ',' . self::scalar($item);
            }
            $query[] = [$name, \implode(',', $parts)];
            return;
        }
        $query[] = [$name, self::scalar($value)];
    }

    /**
     * The same client for an operation that takes no credentials
     * (`security: []`): no credential header, query parameter or cookie.
     */
    public function anonymous(): static
    {
        $copy = clone $this;
        // The copy reports its response on this client.
        $copy->lastResponse = &$this->lastResponse;
        $copy->headers = \array_diff_key($this->headers, $this->credentialHeaders);
        $copy->query = [];
        $copy->cookies = [];
        $copy->digest = null;

        return $copy;
    }

    /**
     * A multipart part with its own `encoding.contentType`: the value as a
     * part of that type (JSON for a JSON type, text otherwise). A file
     * keeps its own type.
     */
    public static function part(mixed $value, string $type): mixed
    {
        if ($value === null) {
            return null;
        }
        if ($value instanceof InputFile) {
            return (object) ['part' => true, 'content' => $value, 'type' => $type];
        }
        $json = \preg_match('#[/+]json\b#', $type) === 1;
        if ($value instanceof \JsonSerializable) {
            $value = $value->jsonSerialize();
        }
        $data = \is_string($value) && !$json ? $value : ($json ? (string) \json_encode($value) : self::scalar($value));

        return (object) ['part' => true, 'content' => $data, 'type' => $type];
    }

    /** array_is_list() for PHP 8.0. */
    public static function isList(array $value): bool
    {
        return $value === [] || \array_keys($value) === \range(0, \count($value) - 1);
    }

    /** A url-encoded field with its own `encoding.style` / `explode`. */
    public static function formField(mixed $value, string $style, bool $explode): mixed
    {
        return $value === null ? null : (object) ['formField' => true, 'value' => $value, 'style' => $style, 'explode' => $explode];
    }

    /** The endpoint requests go to. */
    public function getEndpoint(): string
    {
        return $this->endpoint;
    }

    /**
     * A path parameter as the OpenAPI document serializes it: `simple`
     * (`a,b`), `label` (`.a,b`, exploded `.a.b`) or `matrix` (`;id=a,b`,
     * exploded `;id=a;id=b`); maps as `k,v` pairs (`k=v` exploded). Every
     * value is percent-encoded, the delimiters are not.
     */
    public static function pathValue(mixed $value, string $style = 'simple', bool $explode = false, string $name = ''): string
    {
        $enc = fn (mixed $v): string => \rawurlencode(self::scalar($v));
        $prefix = $style === 'matrix' ? ';' : ($style === 'label' ? '.' : '');
        $joiner = $explode && $style === 'label' ? '.' : ',';
        if ($value instanceof \JsonSerializable) {
            $value = $value->jsonSerialize();
        }
        if (\is_array($value) && self::isList($value)) {
            if ($style === 'matrix') {
                return $explode
                    ? \implode('', \array_map(fn ($v) => ';' . $name . '=' . $enc($v), $value))
                    : ';' . $name . '=' . \implode(',', \array_map($enc, $value));
            }
            return $prefix . \implode($joiner, \array_map($enc, $value));
        }
        if (\is_array($value)) {
            $pairs = [];
            foreach ($value as $k => $v) {
                $pairs[] = $explode ? ($style === 'matrix' ? ';' : '') . $enc($k) . '=' . $enc($v) : $enc($k) . ',' . $enc($v);
            }
            if ($style === 'matrix') {
                return $explode ? \implode('', $pairs) : ';' . $name . '=' . \implode(',', $pairs);
            }
            return $prefix . \implode($explode ? $joiner : ',', $pairs);
        }

        return $style === 'matrix' ? ';' . $name . '=' . $enc($value) : $prefix . $enc($value);
    }

    /**
     * The base URL of an operation with its own `servers`: an absolute URL
     * as it is, a relative one resolved against the client's endpoint.
     */
    public static function serverBase(string $endpoint, string $server): string
    {
        if (\preg_match('~^[a-z][a-z0-9+.-]*://~i', $server) === 1) {
            return \rtrim($server, '/');
        }
        $origin = (string) \preg_replace('~^([a-z][a-z0-9+.-]*://[^/]+).*$~i', '$1', $endpoint);
        if (\str_starts_with($server, '/')) {
            return $origin . \rtrim($server, '/');
        }

        return \rtrim(\rtrim($endpoint, '/') . '/' . $server, '/');
    }

    /** A path or header parameter in the `simple` style: lists and maps comma-separated. */
    public static function simpleValue(mixed $value, bool $explode = false, bool $json = false): string
    {
        if ($json) {
            return (string) json_encode($value instanceof \JsonSerializable ? $value->jsonSerialize() : $value);
        }
        if (\is_array($value) && self::isList($value)) {
            return \implode(',', \array_map([self::class, 'scalar'], $value));
        }
        if (\is_array($value)) {
            $parts = [];
            foreach ($value as $key => $item) {
                $parts[] = $explode ? $key . '=' . self::scalar($item) : $key . ',' . self::scalar($item);
            }
            return \implode(',', $parts);
        }

        return self::scalar($value);
    }

    /** The bytes of every file in a payload, for upload progress. */
    public static function payloadSize(mixed $params): int
    {
        $size = 0;
        foreach ((\is_array($params) ? $params : [$params]) as $value) {
            foreach ((\is_array($value) ? $value : [$value]) as $item) {
                if ($item instanceof InputFile) {
                    $size += $item->getPath() !== null ? (int) \filesize($item->getPath()) : \strlen((string) $item->getData());
                }
            }
        }

        return $size;
    }

    /**
     * A multipart/form-data body. A file (InputFile) is a part with a file
     * name; a list of files is one part per file under the same name; a list
     * of values is one part per value under the same name; anything else
     * one part.
     */
    /**
     * @return resource the body, in a temporary stream that spills to disk
     */
    protected function multipartBody(array $params, string $boundary)
    {
        $body = \fopen('php://temp/maxmemory:2097152', 'w+b');
        if ($body === false) {
            throw new RevenexxException('Cannot buffer the multipart body', 0, 'upload_failed', '');
        }
        /** @param string|resource $value */
        $part = function (string $name, $value, ?string $filename = null, ?string $mimeType = null) use ($body, $boundary): void {
            $head = '--' . $boundary . "\r\n";
            $head .= 'Content-Disposition: form-data; name="' . \addcslashes(\str_replace(["\r", "\n"], ' ', $name), '"\\') . '"';
            if ($filename !== null) {
                $head .= '; filename="' . \addcslashes(\str_replace(["\r", "\n"], ' ', $filename), '"\\') . '"';
                $mimeType = $mimeType ?: 'application/octet-stream';
            }
            if ($mimeType !== null) {
                $head .= "\r\n" . 'Content-Type: ' . $mimeType;
            }
            \fwrite($body, $head . "\r\n\r\n");
            if (\is_resource($value)) {
                \stream_copy_to_stream($value, $body);
                \fclose($value);
            } else {
                \fwrite($body, (string) $value);
            }
            \fwrite($body, "\r\n");
        };
        $file = function (string $name, InputFile $input) use ($part): void {
            $path = $input->getPath();
            $data = $path !== null ? self::openFile($path) : (string) $input->getData();
            $filename = $input->getFilename() ?? ($path !== null ? \basename($path) : $name);
            $mimeType = $input->getMimeType() ?? ($path !== null ? (\mime_content_type($path) ?: null) : null);
            $part($name, $data, $filename, $mimeType);
        };

        // One value: a file, a part with its own type, a complex value as
        // JSON (typed so, the spec's default) or text.
        $one = function (string $name, mixed $value) use ($part, $file): void {
            if ($value instanceof \stdClass && isset($value->part)) {
                if ($value->content instanceof InputFile) {
                    $content = $value->content;
                    $path = $content->getPath();
                    $data = $path !== null ? self::openFile($path) : (string) $content->getData();
                    $part($name, $data, $content->getFilename() ?? ($path !== null ? \basename($path) : $name), $value->type);
                } else {
                    $part($name, (string) $value->content, null, $value->type);
                }
            } elseif ($value instanceof InputFile) {
                $file($name, $value);
            } elseif (\is_array($value) || (\is_object($value) && !$value instanceof \UnitEnum)) {
                $part($name, self::scalar($value), null, 'application/json');
            } else {
                $part($name, self::scalar($value));
            }
        };
        foreach ($params as $name => $value) {
            $name = (string) $name;
            if ($value === null) {
                continue;
            }
            if (\is_array($value) && self::isList($value)) {
                foreach ($value as $item) {
                    $one($name . '[]', $item);
                }
            } else {
                $one($name, $value);
            }
        }

        \fwrite($body, '--' . $boundary . "--\r\n");

        return $body;
    }

    /**
     * A file to upload, opened for streaming. A missing or unreadable path
     * fails the call instead of sending an empty file.
     *
     * @return resource
     */
    private static function openFile(string $path)
    {
        $handle = \is_file($path) && \is_readable($path) ? \fopen($path, 'rb') : false;
        if ($handle === false) {
            throw new RevenexxException('Cannot read the file to upload: ' . $path, 0, 'file_unreadable', '');
        }

        return $handle;
    }

    /**
     * Flatten params array to PHP multiple format
     *
     * @param array $data
     * @param string $prefix
     * @return array
     */
    protected function flatten(array $data, string $prefix = ''): array
    {
        $output = [];

        foreach ($data as $key => $value) {
            $finalKey = $prefix ? "{$prefix}[{$key}]" : $key;

            if (is_array($value)) {
                $output += $this->flatten($value, $finalKey); // @todo: handle name collision here if needed
            } else {
                $output[$finalKey] = $value;
            }
        }

        return $output;
    }

    /**
     * Prepare params for JSON encoding by converting model objects to arrays
     *
     * @param mixed $data
     * @return mixed
     */
    protected function prepareParams($data)
    {
        if (is_array($data)) {
            return array_map([$this, 'prepareParams'], $data);
        }

        if (is_object($data) && method_exists($data, 'toArray')) {
            return $data->toArray();
        }

        return $data;
    }
    /**
     * Prepare params for a query string or a form body: models become arrays
     * and enums (which keep their value in a private property that
     * http_build_query() cannot see) become their value. A query filter like
     * `status=placed` was silently dropped.
     *
     * @param mixed $data
     * @return mixed
     */
    protected function prepareQuery($data)
    {
        if (is_array($data)) {
            return array_map([$this, 'prepareQuery'], $data);
        }

        if (is_object($data) && method_exists($data, 'toArray')) {
            return $this->prepareQuery($data->toArray());
        }

        if ($data instanceof \Stringable) {
            return (string) $data;
        }

        return $data;
    }

    /**
     * Get information about this SDK and the generator that produced it.
     *
     * Contributed by the 'about' plugin.
     *
     * @return array<string, string>
     */
    public function getAbout(): array
    {
        return [
            'name' => 'Revenexx PHP',
            'version' => '0.12.0',
            'language' => 'php',
            'generator' => 'revenexx/sdk-generator',
            'generatorUrl' => 'https://github.com/revenexx/sdk-generator',
        ];
    }
}
