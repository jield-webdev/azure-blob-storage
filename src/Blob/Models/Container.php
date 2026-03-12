<?php

namespace AzureOSS\Storage\Blob\Models;

class Container
{
    private string $_name;

    private string $_url;

    private array $_metadata;

    private ContainerProperties $_properties;

    /**
     * Gets container name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->_name;
    }

    /**
     * Sets container name.
     *
     * @param string $name value.
     */
    public function setName($name): void
    {
        $this->_name = $name;
    }

    /**
     * Gets container url.
     *
     * @return string
     */
    public function getUrl(): string
    {
        return $this->_url;
    }

    /**
     * Sets container url.
     *
     * @param string $url value.
     */
    public function setUrl($url): void
    {
        $this->_url = $url;
    }

    /**
     * Gets container metadata.
     *
     * @return array
     */
    public function getMetadata(): array
    {
        return $this->_metadata;
    }

    /**
     * Sets container metadata.
     *
     * @param array|null $metadata value.
     */
    public function setMetadata(?array $metadata = null): void
    {
        $this->_metadata = $metadata;
    }

    /**
     * Gets container properties
     *
     * @return ContainerProperties
     */
    public function getProperties(): ContainerProperties
    {
        return $this->_properties;
    }

    /**
     * Sets container properties
     *
     * @param ContainerProperties $properties container properties
     */
    public function setProperties(ContainerProperties $properties): void
    {
        $this->_properties = $properties;
    }
}
