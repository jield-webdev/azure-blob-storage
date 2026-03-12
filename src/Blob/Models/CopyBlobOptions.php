<?php

namespace AzureOSS\Storage\Blob\Models;

class CopyBlobOptions extends CopyBlobFromURLOptions
{
    private string $sourceSnapshot;

    /**
     * Gets source snapshot.
     *
     * @return string
     */
    public function getSourceSnapshot(): string
    {
        return $this->sourceSnapshot;
    }

    /**
     * Sets source snapshot.
     *
     * @param string $sourceSnapshot value.
     */
    public function setSourceSnapshot($sourceSnapshot): void
    {
        $this->sourceSnapshot = $sourceSnapshot;
    }
}
