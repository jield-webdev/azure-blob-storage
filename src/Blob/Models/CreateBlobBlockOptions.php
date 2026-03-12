<?php

namespace AzureOSS\Storage\Blob\Models;

class CreateBlobBlockOptions extends BlobServiceOptions
{
    private string $_contentMD5;

    private int $_numberOfConcurrency;

    /**
     * Gets blob contentMD5.
     *
     * @return string
     */
    public function getContentMD5(): string
    {
        return $this->_contentMD5;
    }

    /**
     * Sets blob contentMD5.
     *
     * @param string $contentMD5 value.
     */
    public function setContentMD5($contentMD5): void
    {
        $this->_contentMD5 = $contentMD5;
    }

    /**
     * Gets number of concurrency for sending a blob.
     *
     * @return int
     */
    #[\Override]
    public function getNumberOfConcurrency(): int
    {
        return $this->_numberOfConcurrency;
    }

    /**
     * Sets number of concurrency for sending a blob.
     *
     * @param int $numberOfConcurrency the number of concurrent requests.
     */
    #[\Override]
    public function setNumberOfConcurrency($numberOfConcurrency): void
    {
        $this->_numberOfConcurrency = $numberOfConcurrency;
    }

    /**
     * Construct a CreateBlobBlockOptions object from a createBlobOptions.
     *
     * @return CreateBlobBlockOptions
     */
    public static function create(CreateBlobOptions $createBlobOptions): CreateBlobBlockOptions
    {
        $result = new CreateBlobBlockOptions();
        $result->setTimeout($createBlobOptions->getTimeout());
        $result->setLeaseId($createBlobOptions->getLeaseId());
        $result->setNumberOfConcurrency(
            $createBlobOptions->getNumberOfConcurrency(),
        );
        return $result;
    }
}
