<?php

namespace AzureOSS\Storage\Blob\Models;

use AzureOSS\Storage\Blob\Internal\BlobResources as Resources;
use AzureOSS\Storage\Common\Internal\Utilities;
use AzureOSS\Storage\Common\MarkerContinuationTokenTrait;
use AzureOSS\Storage\Common\Models\MarkerContinuationToken;

class ListBlobsResult
{
    use MarkerContinuationTokenTrait;

    private array $blobPrefixes;

    private array $blobs;

    private string $delimiter;

    private string $prefix;

    private string $marker;

    private int $maxResults;

    private string $containerName;

    /**
     * Creates ListBlobsResult object from parsed XML response.
     *
     * @param array  $parsed   XML response parsed into array.
     * @param string $location Contains the location for the previous
     *                         request.
     *
     * @internal
     *
     * @return ListBlobsResult
     */
    public static function create(array $parsed, $location = ''): ListBlobsResult
    {
        $result = new ListBlobsResult();
        $serviceEndpoint = Utilities::tryGetKeysChainValue(
            $parsed,
            Resources::XTAG_ATTRIBUTES,
            Resources::XTAG_SERVICE_ENDPOINT,
        );
        $containerName = Utilities::tryGetKeysChainValue(
            $parsed,
            Resources::XTAG_ATTRIBUTES,
            Resources::XTAG_CONTAINER_NAME,
        );
        $result->setContainerName($containerName);
        $result->setPrefix(Utilities::tryGetValue(
            $parsed,
            Resources::QP_PREFIX,
        ));
        $result->setMarker(Utilities::tryGetValue(
            $parsed,
            Resources::QP_MARKER,
        ));

        $nextMarker =
            Utilities::tryGetValue($parsed, Resources::QP_NEXT_MARKER);

        if ($nextMarker != null) {
            $result->setContinuationToken(
                new MarkerContinuationToken(
                    $nextMarker,
                    $location,
                ),
            );
        }

        $result->setMaxResults((int) (
            Utilities::tryGetValue($parsed, Resources::QP_MAX_RESULTS, 0)
        ));
        $result->setDelimiter(Utilities::tryGetValue(
            $parsed,
            Resources::QP_DELIMITER,
        ));
        $blobs = [];
        $blobPrefixes = [];
        $rawBlobs = [];
        $rawBlobPrefixes = [];

        if (
            is_array($parsed['Blobs'])
            && array_key_exists('Blob', $parsed['Blobs'])
        ) {
            $rawBlobs = Utilities::getArray($parsed['Blobs']['Blob']);
        }

        foreach ($rawBlobs as $value) {
            $blob = new Blob();
            $blob->setName($value['Name']);
            $blob->setUrl($serviceEndpoint . $containerName . '/' . $value['Name']);
            $blob->setSnapshot(Utilities::tryGetValue($value, 'Snapshot'));
            $blob->setProperties(
                BlobProperties::createFromXml(
                    Utilities::tryGetValue($value, 'Properties'),
                ),
            );
            $blob->setMetadata(
                Utilities::tryGetValue($value, Resources::QP_METADATA, []),
            );

            $blobs[] = $blob;
        }

        if (
            is_array($parsed['Blobs'])
            && array_key_exists('BlobPrefix', $parsed['Blobs'])
        ) {
            $rawBlobPrefixes = Utilities::getArray($parsed['Blobs']['BlobPrefix']);
        }

        foreach ($rawBlobPrefixes as $value) {
            $blobPrefix = new BlobPrefix();
            $blobPrefix->setName($value['Name']);

            $blobPrefixes[] = $blobPrefix;
        }

        $result->setBlobs($blobs);
        $result->setBlobPrefixes($blobPrefixes);

        return $result;
    }

    /**
     * Gets blobs.
     *
     * @return Blob[]
     */
    public function getBlobs(): array
    {
        return $this->blobs;
    }

    /**
     * Sets blobs.
     *
     * @param Blob[] $blobs list of blobs
     */
    protected function setBlobs(array $blobs): void
    {
        $this->blobs = [];
        foreach ($blobs as $blob) {
            $this->blobs[] = clone $blob;
        }
    }

    /**
     * Gets blobPrefixes.
     *
     * @return array
     */
    public function getBlobPrefixes(): array
    {
        return $this->blobPrefixes;
    }

    /**
     * Sets blobPrefixes.
     *
     * @param array $blobPrefixes list of blobPrefixes
     */
    protected function setBlobPrefixes(array $blobPrefixes): void
    {
        $this->blobPrefixes = [];
        foreach ($blobPrefixes as $blob) {
            $this->blobPrefixes[] = clone $blob;
        }
    }

    /**
     * Gets prefix.
     *
     * @return string
     */
    public function getPrefix(): string
    {
        return $this->prefix;
    }

    /**
     * Sets prefix.
     *
     * @param string $prefix value.
     */
    protected function setPrefix($prefix): void
    {
        $this->prefix = $prefix;
    }

    /**
     * Gets prefix.
     *
     * @return string
     */
    public function getDelimiter(): string
    {
        return $this->delimiter;
    }

    /**
     * Sets prefix.
     *
     * @param string $delimiter value.
     */
    protected function setDelimiter($delimiter): void
    {
        $this->delimiter = $delimiter;
    }

    /**
     * Gets marker.
     *
     * @return string
     */
    public function getMarker(): string
    {
        return $this->marker;
    }

    /**
     * Sets marker.
     *
     * @param string $marker value.
     */
    protected function setMarker($marker): void
    {
        $this->marker = $marker;
    }

    /**
     * Gets max results.
     *
     * @return int
     */
    public function getMaxResults(): int
    {
        return $this->maxResults;
    }

    /**
     * Sets max results.
     *
     * @param int $maxResults value.
     */
    protected function setMaxResults($maxResults): void
    {
        $this->maxResults = $maxResults;
    }

    /**
     * Gets container name.
     *
     * @return string
     */
    public function getContainerName(): string
    {
        return $this->containerName;
    }

    /**
     * Sets container name.
     *
     * @param string $containerName value.
     */
    protected function setContainerName($containerName): void
    {
        $this->containerName = $containerName;
    }
}
