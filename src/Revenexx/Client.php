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
        'user-agent' => 'RevenexxPHPSDK/0.11.0 ()',
        'x-sdk-name' => 'Revenexx PHP',
        'x-sdk-platform' => '',
        'x-sdk-language' => 'php',
        'x-sdk-version' => '0.11.0',
    ];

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
     * Make an API call
     *
     * @param string $method
     * @param string $path
     * @param array $params
     * @param array $headers
     * @return array|string
     * @throws RevenexxException
     */
    public function call(
        string $method,
        string $path = '',
        array $headers = [],
        array $params = [],
        ?string $responseType = null
    ) {
        $headers = array_merge($this->headers, $headers);
        $ch = curl_init($this->endpoint . $path . (($method == self::METHOD_GET && !empty($params)) ? '?' . http_build_query($this->prepareQuery($params)) : ''));
        $responseHeaders = [];

        switch ($headers['content-type']) {
            case 'application/json':
                $query = json_encode($this->prepareParams($params));
                break;

            case 'multipart/form-data':
                $query = $this->flatten($this->prepareQuery($params));
                break;

            default:
                $query = http_build_query($this->prepareQuery($params));
                break;
        }

        $headerLines = [];
        foreach ($headers as $i => $header) {
            $headerLines[] = $i . ':' . $header;
        }

        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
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

        if ($method != self::METHOD_GET) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $query);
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

        $responseBody   = curl_exec($ch);
        $contentType    = $responseHeaders['content-type'] ?? '';
        $responseStatus = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        $warnings = $responseHeaders['x-revenexx-warning'] ?? '';
        if ($warnings) {
            foreach (explode(';', $warnings) as $warning) {
                \trigger_error($warning, E_USER_WARNING);
            }
        }

        if (\is_string($responseBody) && str_starts_with($contentType, 'application/json')) {
            $responseBody = json_decode($responseBody, true);
        }

        if (curl_errno($ch)) {
            throw new RevenexxException(curl_error($ch), $responseStatus, $responseBody['type'] ?? '', $responseBody);
        }

        curl_close($ch);

        if ($responseStatus >= 400) {
            if (is_array($responseBody)) {
                throw new RevenexxException($responseBody['error'] ?? $responseBody['message'] ?? '', $responseStatus, $responseBody['type'] ?? '', json_encode($responseBody));
            } else {
                throw new RevenexxException($responseBody, $responseStatus, '', $responseBody);
            }
        }

        if ($responseType === 'location') {
            return $responseHeaders['location'];
        }

        return $responseBody;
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
            'version' => '0.11.0',
            'language' => 'php',
            'generator' => 'revenexx/sdk-generator',
            'generatorUrl' => 'https://github.com/revenexx/sdk-generator',
        ];
    }
}
