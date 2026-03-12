<?php

namespace AzureOSS\Storage\Blob\Models;

class SetBlobPropertiesOptions extends BlobServiceOptions
{
    private BlobProperties $_blobProperties;

    private string $_sequenceNumberAction;

    /**
     * Creates a new SetBlobPropertiesOptions with a specified BlobProperties
     * instance.
     *
     * @param BlobProperties|null $blobProperties The blob properties instance.
     */
    public function __construct(?BlobProperties $blobProperties = null)
    {
        parent::__construct();
        $this->_blobProperties = $blobProperties instanceof \AzureOSS\Storage\Blob\Models\BlobProperties
            ? clone $blobProperties : new BlobProperties();
    }

    /**
     * Gets blob sequenceNumber.
     *
     * @return int
     */
    public function getSequenceNumber(): int
    {
        return $this->_blobProperties->getSequenceNumber();
    }

    /**
     * Sets blob sequenceNumber.
     *
     * @param int $sequenceNumber value.
     */
    public function setSequenceNumber($sequenceNumber): void
    {
        $this->_blobProperties->setSequenceNumber($sequenceNumber);
    }

    /**
     * Gets lease Id for the blob
     *
     * @return string
     */
    public function getSequenceNumberAction(): string
    {
        return $this->_sequenceNumberAction;
    }

    /**
     * Sets lease Id for the blob
     *
     * @param string $sequenceNumberAction action.
     */
    public function setSequenceNumberAction($sequenceNumberAction): void
    {
        $this->_sequenceNumberAction = $sequenceNumberAction;
    }

    /**
     * Gets blob contentLength.
     *
     * @return int
     */
    public function getContentLength(): int
    {
        return $this->_blobProperties->getContentLength();
    }

    /**
     * Sets blob contentLength.
     *
     * @param int $contentLength value.
     */
    public function setContentLength($contentLength): void
    {
        $this->_blobProperties->setContentLength($contentLength);
    }

    /**
     * Gets ContentType.
     *
     * @return string
     */
    public function getContentType(): string
    {
        return $this->_blobProperties->getContentType();
    }

    /**
     * Sets ContentType.
     *
     * @param string $contentType value.
     */
    public function setContentType($contentType): void
    {
        $this->_blobProperties->setContentType($contentType);
    }

    /**
     * Gets ContentEncoding.
     *
     * @return string
     */
    public function getContentEncoding(): string
    {
        return $this->_blobProperties->getContentEncoding();
    }

    /**
     * Sets ContentEncoding.
     *
     * @param string $contentEncoding value.
     */
    public function setContentEncoding($contentEncoding): void
    {
        $this->_blobProperties->setContentEncoding($contentEncoding);
    }

    /**
     * Gets ContentLanguage.
     *
     * @return string
     */
    public function getContentLanguage(): string
    {
        return $this->_blobProperties->getContentLanguage();
    }

    /**
     * Sets ContentLanguage.
     *
     * @param string $contentLanguage value.
     */
    public function setContentLanguage($contentLanguage): void
    {
        $this->_blobProperties->setContentLanguage($contentLanguage);
    }

    /**
     * Gets ContentMD5.
     */
    public function getContentMD5(): string
    {
        return $this->_blobProperties->getContentMD5();
    }

    /**
     * Sets blob ContentMD5.
     *
     * @param string $contentMD5 value.
     */
    public function setContentMD5($contentMD5): void
    {
        $this->_blobProperties->setContentMD5($contentMD5);
    }

    /**
     * Gets cache control.
     *
     * @return string
     */
    public function getCacheControl(): string
    {
        return $this->_blobProperties->getCacheControl();
    }

    /**
     * Sets cacheControl.
     *
     * @param string $cacheControl value to use.
     */
    public function setCacheControl($cacheControl): void
    {
        $this->_blobProperties->setCacheControl($cacheControl);
    }

    /**
     * Gets content disposition.
     *
     * @return string
     */
    public function getContentDisposition(): string
    {
        return $this->_blobProperties->getContentDisposition();
    }

    /**
     * Sets contentDisposition.
     *
     * @param string $contentDisposition value to use.
     */
    public function setContentDisposition($contentDisposition): void
    {
        $this->_blobProperties->setContentDisposition($contentDisposition);
    }
}
