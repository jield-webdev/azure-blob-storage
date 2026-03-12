<?php

namespace AzureOSS\Storage\Blob\Models;

class GetBlobPropertiesOptions extends BlobServiceOptions
{
    private string $_snapshot;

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
}
