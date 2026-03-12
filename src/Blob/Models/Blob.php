<?php

namespace AzureOSS\Storage\Blob\Models;

class Blob
{
    private string $_name;

    private string $_url;

    private string $_snapshot;

    private array $_metadata;

    private BlobProperties $_properties;

    /**
     * Gets blob name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->_name;
    }

    /**
     * Sets blob name.
     *
     * @param string $name value.
     */
    public function setName($name): void
    {
        $this->_name = $name;
    }

    /**
     * Gets blob snapshot.
     *
     * @return string
     */
    public function getSnapshot(): string
    {
        return $this->_snapshot;
    }

    /**
     * Sets blob snapshot.
     *
     * @param string $snapshot value.
     */
    public function setSnapshot($snapshot): void
    {
        $this->_snapshot = $snapshot;
    }

    /**
     * Gets blob url.
     *
     * @return string
     */
    public function getUrl(): string
    {
        return $this->_url;
    }

    /**
     * Sets blob url.
     *
     * @param string $url value.
     */
    public function setUrl($url): void
    {
        $this->_url = $url;
    }

    /**
     * Gets blob metadata.
     *
     * @return array
     */
    public function getMetadata(): array
    {
        return $this->_metadata;
    }

    /**
     * Sets blob metadata.
     *
     * @param array|null $metadata value.
     */
    public function setMetadata(?array $metadata = null): void
    {
        $this->_metadata = $metadata;
    }

    /**
     * Gets blob properties.
     *
     * @return BlobProperties
     */
    public function getProperties(): BlobProperties
    {
        return $this->_properties;
    }

    /**
     * Sets blob properties.
     *
     * @param BlobProperties $properties value.
     */
    public function setProperties($properties): void
    {
        $this->_properties = $properties;
    }
}
