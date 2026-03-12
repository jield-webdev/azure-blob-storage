<?php

namespace AzureOSS\Storage\Blob\Models;

use AzureOSS\Storage\Common\Internal\Validate;
use AzureOSS\Storage\Common\MarkerContinuationTokenTrait;

class ListBlobsOptions extends BlobServiceOptions
{
    use MarkerContinuationTokenTrait;

    private string $_prefix;

    private string $_delimiter;

    private int $_maxResults;

    private bool $_includeMetadata;

    private bool $_includeSnapshots;

    private bool $_includeUncommittedBlobs;

    private bool $_includeCopy;

    private bool $_includeDeleted;

    /**
     * Gets prefix.
     *
     * @return string
     */
    public function getPrefix(): string
    {
        return $this->_prefix;
    }

    /**
     * Sets prefix.
     *
     * @param string $prefix value.
     */
    public function setPrefix($prefix): void
    {
        Validate::canCastAsString($prefix, 'prefix');
        $this->_prefix = $prefix;
    }

    /**
     * Gets delimiter.
     *
     * @return string
     */
    public function getDelimiter(): string
    {
        return $this->_delimiter;
    }

    /**
     * Sets prefix.
     *
     * @param string $delimiter value.
     */
    public function setDelimiter($delimiter): void
    {
        Validate::canCastAsString($delimiter, 'delimiter');
        $this->_delimiter = $delimiter;
    }

    /**
     * Gets max results.
     *
     * @return int
     */
    public function getMaxResults(): int
    {
        return $this->_maxResults;
    }

    /**
     * Sets max results.
     *
     * @param int $maxResults value.
     */
    public function setMaxResults($maxResults): void
    {
        Validate::isInteger($maxResults, 'maxResults');
        $this->_maxResults = $maxResults;
    }

    /**
     * Indicates if metadata is included or not.
     *
     * @return bool
     */
    public function getIncludeMetadata(): bool
    {
        return $this->_includeMetadata;
    }

    /**
     * Sets the include metadata flag.
     *
     * @param bool $includeMetadata value.
     */
    public function setIncludeMetadata($includeMetadata): void
    {
        Validate::isBoolean($includeMetadata);
        $this->_includeMetadata = $includeMetadata;
    }

    /**
     * Indicates if snapshots is included or not.
     *
     * @return bool
     */
    public function getIncludeSnapshots(): bool
    {
        return $this->_includeSnapshots;
    }

    /**
     * Sets the include snapshots flag.
     *
     * @param bool $includeSnapshots value.
     */
    public function setIncludeSnapshots($includeSnapshots): void
    {
        Validate::isBoolean($includeSnapshots);
        $this->_includeSnapshots = $includeSnapshots;
    }

    /**
     * Indicates if uncommittedBlobs is included or not.
     *
     * @return bool
     */
    public function getIncludeUncommittedBlobs(): bool
    {
        return $this->_includeUncommittedBlobs;
    }

    /**
     * Sets the include uncommittedBlobs flag.
     *
     * @param bool $includeUncommittedBlobs value.
     */
    public function setIncludeUncommittedBlobs($includeUncommittedBlobs): void
    {
        Validate::isBoolean($includeUncommittedBlobs);
        $this->_includeUncommittedBlobs = $includeUncommittedBlobs;
    }

    /**
     * Indicates if copy is included or not.
     *
     * @return bool
     */
    public function getIncludeCopy(): bool
    {
        return $this->_includeCopy;
    }

    /**
     * Sets the include copy flag.
     *
     * @param bool $includeCopy value.
     */
    public function setIncludeCopy($includeCopy): void
    {
        Validate::isBoolean($includeCopy);
        $this->_includeCopy = $includeCopy;
    }

    /**
     * Indicates if deleted is included or not.
     *
     * @return bool
     */
    public function getIncludeDeleted(): bool
    {
        return $this->_includeDeleted;
    }

    /**
     * Sets the include deleted flag.
     *
     * @param bool $includeDeleted value.
     */
    public function setIncludeDeleted($includeDeleted): void
    {
        Validate::isBoolean($includeDeleted);
        $this->_includeDeleted = $includeDeleted;
    }
}
