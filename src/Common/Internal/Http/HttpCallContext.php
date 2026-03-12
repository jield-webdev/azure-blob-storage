<?php

namespace AzureOSS\Storage\Common\Internal\Http;

use AzureOSS\Storage\Common\Internal\Resources;
use AzureOSS\Storage\Common\Internal\Utilities;
use AzureOSS\Storage\Common\Internal\Validate;
use AzureOSS\Storage\Common\Models\ServiceOptions;

class HttpCallContext implements \Stringable
{
    private ?string $_method = null;

    private array $_headers = [];

    private array $_queryParams = [];

    private array $_postParameters = [];

    private ?string $_uri = null;

    private ?string $_path = null;

    private array $_statusCodes = [];

    private ?string $_body = null;

    private ServiceOptions $_serviceOptions;

    /**
     * Default constructor.
     */
    public function __construct()
    {
        $this->_serviceOptions = new ServiceOptions();
    }

    /**
     * Gets method.
     *
     * @return string
     */
    public function getMethod(): ?string
    {
        return $this->_method;
    }

    /**
     * Sets method.
     *
     * @param string $method The method value.
     */
    public function setMethod($method): void
    {
        Validate::canCastAsString($method, 'method');

        $this->_method = $method;
    }

    /**
     * Gets headers.
     *
     * @return array
     */
    public function getHeaders(): array
    {
        return $this->_headers;
    }

    /**
     * Sets headers.
     *
     * Ignores the header if its value is empty.
     *
     * @param array $headers The headers value.
     */
    public function setHeaders(array $headers): void
    {
        $this->_headers = [];
        foreach ($headers as $key => $value) {
            $this->addHeader($key, $value);
        }
    }

    /**
     * Gets queryParams.
     *
     * @return array
     */
    public function getQueryParameters(): array
    {
        return $this->_queryParams;
    }

    /**
     * Sets queryParams.
     *
     * Ignores the query variable if its value is empty.
     *
     * @param array $queryParams The queryParams value.
     */
    public function setQueryParameters(array $queryParams): void
    {
        $this->_queryParams = [];
        foreach ($queryParams as $key => $value) {
            $this->addQueryParameter($key, $value);
        }
    }

    /**
     * Gets uri.
     *
     * @return string
     */
    public function getUri(): ?string
    {
        return $this->_uri;
    }

    /**
     * Sets uri.
     *
     * @param string $uri The uri value.
     */
    public function setUri($uri): void
    {
        Validate::canCastAsString($uri, 'uri');

        $this->_uri = $uri;
    }

    /**
     * Gets path.
     *
     * @return string
     */
    public function getPath(): ?string
    {
        return $this->_path;
    }

    /**
     * Sets path.
     *
     * @param string $path The path value.
     */
    public function setPath($path): void
    {
        Validate::canCastAsString($path, 'path');

        $this->_path = $path;
    }

    /**
     * Gets statusCodes.
     *
     * @return array
     */
    public function getStatusCodes(): array
    {
        return $this->_statusCodes;
    }

    /**
     * Sets statusCodes.
     *
     * @param array $statusCodes The statusCodes value.
     */
    public function setStatusCodes(array $statusCodes): void
    {
        $this->_statusCodes = [];
        foreach ($statusCodes as $value) {
            $this->addStatusCode($value);
        }
    }

    /**
     * Gets body.
     *
     * @return string
     */
    public function getBody(): ?string
    {
        return $this->_body;
    }

    /**
     * Sets body.
     *
     * @param string $body The body value.
     */
    public function setBody($body): void
    {
        Validate::canCastAsString($body, 'body');

        $this->_body = $body;
    }

    /**
     * Adds or sets header pair.
     *
     * @param string $name  The HTTP header name.
     * @param string $value The HTTP header value.
     */
    public function addHeader($name, $value): void
    {
        Validate::canCastAsString($name, 'name');
        Validate::canCastAsString($value, 'value');

        $this->_headers[$name] = $value;
    }

    /**
     * Adds or sets header pair.
     *
     * Ignores header if it's value satisfies empty().
     *
     * @param string $name  The HTTP header name.
     * @param string $value The HTTP header value.
     */
    public function addOptionalHeader($name, $value): void
    {
        Validate::canCastAsString($name, 'name');
        Validate::canCastAsString($value, 'value');

        if (!empty($value)) {
            $this->_headers[$name] = $value;
        }
    }

    /**
     * Removes header from the HTTP request headers.
     *
     * @param string $name The HTTP header name.
     */
    public function removeHeader($name): void
    {
        Validate::canCastAsString($name, 'name');
        Validate::notNullOrEmpty($name, 'name');

        unset($this->_headers[$name]);
    }

    /**
     * Adds or sets query parameter pair.
     *
     * @param string $name  The URI query parameter name.
     * @param string $value The URI query parameter value.
     */
    public function addQueryParameter($name, $value): void
    {
        Validate::canCastAsString($name, 'name');
        Validate::canCastAsString($value, 'value');

        $this->_queryParams[$name] = $value;
    }

    /**
     * Gets HTTP POST parameters.
     *
     * @return array
     */
    public function getPostParameters(): array
    {
        return $this->_postParameters;
    }

    /**
     * Sets HTTP POST parameters.
     *
     * @param array $postParameters The HTTP POST parameters.
     */
    public function setPostParameters(array $postParameters): void
    {
        Validate::isArray($postParameters, 'postParameters');
        $this->_postParameters = $postParameters;
    }

    /**
     * Adds or sets query parameter pair.
     *
     * Ignores query parameter if it's value satisfies empty().
     *
     * @param string $name  The URI query parameter name.
     * @param string $value The URI query parameter value.
     */
    public function addOptionalQueryParameter($name, $value): void
    {
        Validate::canCastAsString($name, 'name');
        Validate::canCastAsString($value, 'value');

        if (!empty($value)) {
            $this->_queryParams[$name] = $value;
        }
    }

    /**
     * Adds status code to the expected status codes.
     *
     * @param int $statusCode The expected status code.
     */
    public function addStatusCode($statusCode): void
    {
        Validate::isInteger($statusCode, 'statusCode');

        $this->_statusCodes[] = $statusCode;
    }

    /**
     * Gets header value.
     *
     * @param string $name The header name.
     */
    public function getHeader($name)
    {
        return Utilities::tryGetValue($this->_headers, $name);
    }

    /**
     * Gets the saved service options
     *
     * @return ServiceOptions
     */
    public function getServiceOptions(): ServiceOptions
    {
        if ($this->_serviceOptions == null) {
            $this->_serviceOptions = new ServiceOptions();
        }

        return $this->_serviceOptions;
    }

    /**
     * Sets the service options
     *
     * @param ServiceOptions $serviceOptions the service options to be set.
     */
    public function setServiceOptions(ServiceOptions $serviceOptions): void
    {
        $this->_serviceOptions = $serviceOptions;
    }

    /**
     * Converts the context object to string.
     *
     * @return string
     */
    public function __toString(): string
    {
        $headers = Resources::EMPTY_STRING;
        $uri = $this->_uri;

        if ($uri === null) {
            $uri = '/';
        } elseif ($uri[strlen($uri) - 1] != '/') {
            $uri .= '/';
        }

        foreach ($this->_headers as $key => $value) {
            $headers .= sprintf('%s: %s%s', $key, $value, PHP_EOL);
        }

        $str = "$this->_method {$uri}$this->_path HTTP/1.1\n{$headers}\n";
        $str .= $this->_body;

        return $str;
    }
}
