<?php

namespace AzureOSS\Storage\Blob\Models;

use AzureOSS\Storage\Blob\Internal\BlobResources as Resources;
use AzureOSS\Storage\Common\Internal\MetadataTrait;
use AzureOSS\Storage\Common\Internal\Utilities;
use AzureOSS\Storage\Common\Internal\Validate;

class GetContainerPropertiesResult
{
    use MetadataTrait;

    private string $leaseStatus;

    private string $leaseState;

    private string $leaseDuration;

    private string $publicAccess;

    /**
     * Gets blob leaseStatus.
     *
     * @return string
     */
    public function getLeaseStatus(): string
    {
        return $this->leaseStatus;
    }

    /**
     * Sets blob leaseStatus.
     *
     * @param string $leaseStatus value.
     */
    public function setLeaseStatus($leaseStatus): void
    {
        $this->leaseStatus = $leaseStatus;
    }

    /**
     * Gets blob lease state.
     *
     * @return string
     */
    public function getLeaseState(): string
    {
        return $this->leaseState;
    }

    /**
     * Sets blob lease state.
     *
     * @param string $leaseState value.
     */
    public function setLeaseState($leaseState): void
    {
        $this->leaseState = $leaseState;
    }

    /**
     * Gets blob lease duration.
     *
     * @return string
     */
    public function getLeaseDuration(): string
    {
        return $this->leaseDuration;
    }

    /**
     * Sets blob leaseStatus.
     *
     * @param string $leaseDuration value.
     */
    public function setLeaseDuration($leaseDuration): void
    {
        $this->leaseDuration = $leaseDuration;
    }

    /**
     * Gets container publicAccess.
     *
     * @return string
     */
    public function getPublicAccess(): string
    {
        return $this->publicAccess;
    }

    /**
     * Sets container publicAccess.
     *
     * @param string $publicAccess value.
     */
    public function setPublicAccess($publicAccess): void
    {
        Validate::isTrue(
            PublicAccessType::isValid($publicAccess),
            Resources::INVALID_BLOB_PAT_MSG,
        );
        $this->publicAccess = $publicAccess;
    }

    /**
     * Create an instance using the response headers from the API call.
     *
     * @param array $responseHeaders The array contains all the response headers
     *
     * @internal
     *
     * @return GetContainerPropertiesResult
     */
    public static function create(array $responseHeaders): GetContainerPropertiesResult
    {
        $result = static::createMetadataResult($responseHeaders);

        $result->setLeaseStatus(Utilities::tryGetValueInsensitive(
            Resources::X_MS_LEASE_STATUS,
            $responseHeaders,
        ));
        $result->setLeaseState(Utilities::tryGetValueInsensitive(
            Resources::X_MS_LEASE_STATE,
            $responseHeaders,
        ));
        $result->setLeaseDuration(Utilities::tryGetValueInsensitive(
            Resources::X_MS_LEASE_DURATION,
            $responseHeaders,
        ));
        $result->setPublicAccess(Utilities::tryGetValueInsensitive(
            Resources::X_MS_BLOB_PUBLIC_ACCESS,
            $responseHeaders,
        ));

        return $result;
    }
}
