<?php

namespace AzureOSS\Storage\Blob\Models;

class CreateBlobSnapshotOptions extends BlobServiceOptions
{
    private array $_metadata;

    /**
     * Gets metadata.
     *
     * @return array
     */
    public function getMetadata(): array
    {
        return $this->_metadata;
    }

    /**
     * Sets metadata.
     *
     * @param array $metadata The metadata array.
     */
    public function setMetadata(array $metadata): void
    {
        $this->_metadata = $metadata;
    }
}
