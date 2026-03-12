<?php

namespace AzureOSS\Storage\Blob\Models;

use AzureOSS\Storage\Blob\Internal\BlobResources as Resources;
use AzureOSS\Storage\Common\Internal\Utilities;

class CopyState
{
    private string $_copyId;

    private \DateTime $_completionTime;

    private string $_status;

    private string $_statusDescription;

    private string $_source;

    private int $_bytesCopied;

    private int $_totalBytes;

    /**
     * Creates CopyState object from $parsed response in array representation of XML elements
     *
     * @param array $parsed parsed response in array format.
     *
     * @internal
     *
     * @return \AzureOSS\Storage\Blob\Models\CopyState
     */
    public static function createFromXml(array $parsed): CopyState
    {
        $result = new CopyState();
        $clean = array_change_key_case($parsed);

        $copyCompletionTime = Utilities::tryGetValue($clean, 'copycompletiontime');
        if (null !== $copyCompletionTime) {
            $copyCompletionTime = Utilities::rfc1123ToDateTime($copyCompletionTime);
            $result->setCompletionTime($copyCompletionTime);
        }

        $result->setCopyId(Utilities::tryGetValue($clean, 'copyid'));
        $result->setStatus(Utilities::tryGetValue($clean, 'copystatus'));
        $result->setStatusDescription(Utilities::tryGetValue($clean, 'copystatusdescription'));
        $result->setSource(Utilities::tryGetValue($clean, 'copysource'));

        $copyProgress = Utilities::tryGetValue($clean, 'copyprogress');

        if (null !== $copyProgress && str_contains($copyProgress, '/')) {
            $parts = explode('/', $copyProgress);
            $bytesCopied = (int) ($parts[0]);
            $totalBytes = (int) ($parts[1]);

            $result->setBytesCopied($bytesCopied);
            $result->setTotalBytes($totalBytes);
        }

        return $result;
    }

    /**
     * Creates CopyState object from $parsed response in array representation of http headers
     *
     * @param array $parsed parsed response in array format.
     *
     * @internal
     *
     * @return \AzureOSS\Storage\Blob\Models\CopyState
     */
    public static function createFromHttpHeaders(array $parsed): CopyState
    {
        $result = new CopyState();
        $clean = array_change_key_case($parsed);

        $copyCompletionTime = Utilities::tryGetValue($clean, Resources::X_MS_COPY_COMPLETION_TIME);
        if (null !== $copyCompletionTime) {
            $copyCompletionTime = Utilities::rfc1123ToDateTime($copyCompletionTime);
            $result->setCompletionTime($copyCompletionTime);
        }

        $result->setCopyId(Utilities::tryGetValue($clean, Resources::X_MS_COPY_ID));
        $result->setStatus(Utilities::tryGetValue($clean, Resources::X_MS_COPY_STATUS));
        $result->setStatusDescription(Utilities::tryGetValue($clean, Resources::X_MS_COPY_STATUS_DESCRIPTION));
        $result->setSource(Utilities::tryGetValue($clean, Resources::X_MS_COPY_SOURCE));

        $copyProgress = Utilities::tryGetValue($clean, Resources::X_MS_COPY_PROGRESS);
        if (null !== $copyProgress && str_contains($copyProgress, '/')) {
            $parts = explode('/', $copyProgress);
            $bytesCopied = (int) ($parts[0]);
            $totalBytes = (int) ($parts[1]);

            $result->setBytesCopied($bytesCopied);
            $result->setTotalBytes($totalBytes);
        }

        return $result;
    }

    /**
     * Gets copy Id
     *
     * @return string
     */
    public function getCopyId(): string
    {
        return $this->_copyId;
    }

    /**
     * Sets copy Id
     *
     * @param string $copyId the blob copy id.
     *
     * @internal
     */
    protected function setCopyId($copyId): void
    {
        $this->_copyId = $copyId;
    }

    /**
     * Gets copy completion time
     *
     * @return \DateTime
     */
    public function getCompletionTime(): \DateTime
    {
        return $this->_completionTime;
    }

    /**
     * Sets copy completion time
     *
     * @param \DateTime $completionTime the copy completion time.
     *
     * @internal
     */
    protected function setCompletionTime($completionTime): void
    {
        $this->_completionTime = $completionTime;
    }

    /**
     * Gets copy status
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->_status;
    }

    /**
     * Sets copy status
     *
     * @param string $status the copy status.
     *
     * @internal
     */
    protected function setStatus($status): void
    {
        $this->_status = $status;
    }

    /**
     * Gets copy status description
     *
     * @return string
     */
    public function getStatusDescription(): string
    {
        return $this->_statusDescription;
    }

    /**
     * Sets copy status description
     *
     * @param string $statusDescription the copy status description.
     *
     * @internal
     */
    protected function setStatusDescription($statusDescription): void
    {
        $this->_statusDescription = $statusDescription;
    }

    /**
     * Gets copy source
     *
     * @return string
     */
    public function getSource(): string
    {
        return $this->_source;
    }

    /**
     * Sets copy source
     *
     * @param string $source the copy source.
     *
     * @internal
     */
    protected function setSource($source): void
    {
        $this->_source = $source;
    }

    /**
     * Gets bytes copied
     *
     * @return int
     */
    public function getBytesCopied(): int
    {
        return $this->_bytesCopied;
    }

    /**
     * Sets bytes copied
     *
     * @param int $bytesCopied the bytes copied.
     *
     * @internal
     */
    protected function setBytesCopied($bytesCopied): void
    {
        $this->_bytesCopied = $bytesCopied;
    }

    /**
     * Gets total bytes to be copied
     *
     * @return int
     */
    public function getTotalBytes(): int
    {
        return $this->_bytesCopied;
    }

    /**
     * Sets total bytes to be copied
     *
     * @param int $totalBytes the bytes copied.
     *
     * @internal
     */
    protected function setTotalBytes($totalBytes): void
    {
        $this->_totalBytes = $totalBytes;
    }
}
