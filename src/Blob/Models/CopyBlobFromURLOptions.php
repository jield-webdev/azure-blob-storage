<?php

namespace AzureOSS\Storage\Blob\Models;

class CopyBlobFromURLOptions extends BlobServiceOptions
{
    use AccessTierTrait;

    private string $sourceLeaseId;

    private array $sourceAccessConditions;

    private array $metadata;

    private bool $isIncrementalCopy;

    /**
     * Gets source access condition
     *
     * @return AccessCondition[]
     */
    public function getSourceAccessConditions(): array
    {
        return $this->sourceAccessConditions;
    }

    /**
     * Sets source access condition
     *
     * @param array $sourceAccessConditions value to use.
     */
    public function setSourceAccessConditions($sourceAccessConditions): void
    {
        if (
            null !== $sourceAccessConditions
            && is_array($sourceAccessConditions)
        ) {
            $this->sourceAccessConditions = $sourceAccessConditions;
        } else {
            $this->sourceAccessConditions = [$sourceAccessConditions];
        }
    }

    /**
     * Gets metadata.
     *
     * @return array
     */
    public function getMetadata(): array
    {
        return $this->metadata;
    }

    /**
     * Sets metadata.
     *
     * @param array $metadata value.
     */
    public function setMetadata(array $metadata): void
    {
        $this->metadata = $metadata;
    }

    /**
     * Gets source lease ID.
     *
     * @return string
     */
    public function getSourceLeaseId(): string
    {
        return $this->sourceLeaseId;
    }

    /**
     * Sets source lease ID.
     *
     * @param string $sourceLeaseId value.
     */
    public function setSourceLeaseId($sourceLeaseId): void
    {
        $this->sourceLeaseId = $sourceLeaseId;
    }

    /**
     * Gets isIncrementalCopy.
     *
     * @return bool
     */
    public function getIsIncrementalCopy(): bool
    {
        return $this->isIncrementalCopy;
    }

    /**
     * Sets isIncrementalCopy.
     *
     * @param bool $isIncrementalCopy
     */
    public function setIsIncrementalCopy($isIncrementalCopy): void
    {
        $this->isIncrementalCopy = $isIncrementalCopy;
    }
}
