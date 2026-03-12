<?php

namespace AzureOSS\Storage\Common\Models;

use AzureOSS\Storage\Common\Internal\Utilities;

class Metrics
{
    private string $_version;

    private bool $_enabled;

    private bool $_includeAPIs;

    private RetentionPolicy $_retentionPolicy;

    /**
     * Creates object from $parsedResponse.
     *
     * @internal
     *
     * @param array $parsedResponse XML response parsed into array.
     *
     * @return Metrics
     */
    public static function create(array $parsedResponse): Metrics
    {
        $result = new Metrics();
        $result->setVersion($parsedResponse['Version']);
        $result->setEnabled(Utilities::toBoolean($parsedResponse['Enabled']));
        if ($result->getEnabled()) {
            $result->setIncludeAPIs(
                Utilities::toBoolean($parsedResponse['IncludeAPIs']),
            );
        }

        $result->setRetentionPolicy(
            RetentionPolicy::create($parsedResponse['RetentionPolicy']),
        );

        return $result;
    }

    /**
     * Gets retention policy
     *
     * @return RetentionPolicy
     */
    public function getRetentionPolicy(): RetentionPolicy
    {
        return $this->_retentionPolicy;
    }

    /**
     * Sets retention policy
     *
     * @param RetentionPolicy $policy object to use
     */
    public function setRetentionPolicy(RetentionPolicy $policy): void
    {
        $this->_retentionPolicy = $policy;
    }

    /**
     * Gets include APIs.
     *
     * @return bool
     */
    public function getIncludeAPIs(): bool
    {
        return $this->_includeAPIs;
    }

    /**
     * Sets include APIs.
     *
     * @param bool $includeAPIs value to use.
     */
    public function setIncludeAPIs($includeAPIs): void
    {
        $this->_includeAPIs = $includeAPIs;
    }

    /**
     * Gets enabled.
     *
     * @return bool
     */
    public function getEnabled(): bool
    {
        return $this->_enabled;
    }

    /**
     * Sets enabled.
     *
     * @param bool $enabled value to use.
     */
    public function setEnabled($enabled): void
    {
        $this->_enabled = $enabled;
    }

    /**
     * Gets version
     *
     * @return string
     */
    public function getVersion(): string
    {
        return $this->_version;
    }

    /**
     * Sets version
     *
     * @param string $version new value.
     */
    public function setVersion($version): void
    {
        $this->_version = $version;
    }

    /**
     * Converts this object to array with XML tags
     *
     * @internal
     *
     * @return array
     */
    public function toArray(): array
    {
        $array = [
            'Version' => $this->_version,
            'Enabled' => Utilities::booleanToString($this->_enabled),
        ];
        if ($this->_enabled) {
            $array['IncludeAPIs'] = Utilities::booleanToString($this->_includeAPIs);
        }

        $array['RetentionPolicy'] = empty($this->_retentionPolicy)
            ? null
            : $this->_retentionPolicy->toArray();

        return $array;
    }
}
