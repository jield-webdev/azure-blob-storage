<?php

namespace AzureOSS\Storage\Blob\Models;

use AzureOSS\Storage\Blob\Internal\BlobResources as Resources;
use AzureOSS\Storage\Common\Internal\Utilities;
use AzureOSS\Storage\Common\MarkerContinuationTokenTrait;
use AzureOSS\Storage\Common\Models\MarkerContinuationToken;

class ListBlobsResult
{
	use MarkerContinuationTokenTrait;

	private array $blobPrefixes = [];

	private array $blobs = [];

	private ?string $delimiter = null;

	private ?string $prefix = null;

	private ?string $marker = null;

	private int $maxResults = 0;

	private ?string $containerName = null;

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
		// SimpleXML represents empty elements as empty arrays.
		$parsed = array_filter($parsed, static fn($value): bool => $value !== []);
		$result = new ListBlobsResult();
		$serviceEndpoint = Utilities::tryGetKeysChainValue(
			$parsed,
			Resources::XTAG_ATTRIBUTES,
			Resources::XTAG_SERVICE_ENDPOINT,
		);
		$baseUrl = is_string($serviceEndpoint) ? rtrim($serviceEndpoint, '/') . '/' : '';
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

		$nextMarker = Utilities::tryGetValue($parsed, Resources::QP_NEXT_MARKER);

		if (is_string($nextMarker) && $nextMarker !== '') {
			$result->setContinuationToken(
				new MarkerContinuationToken(
					$nextMarker,
					$location,
				),
			);
		}

		$result->setMaxResults((int) Utilities::tryGetValue($parsed, Resources::QP_MAX_RESULTS, 0));
		$result->setDelimiter(Utilities::tryGetValue(
			$parsed,
			Resources::QP_DELIMITER,
		));
		$blobs = [];
		$blobPrefixes = [];
		$entries = $parsed['Blobs'] ?? [];
		$rawBlobs = Utilities::getArray($entries['Blob'] ?? []);

		foreach ($rawBlobs as $value) {
			$blob = new Blob();
			$blob->setName($value['Name']);
			$encodedName = str_replace('%2F', '/', rawurlencode($value['Name']));
			$blob->setUrl($baseUrl . $containerName . '/' . $encodedName);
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

		$rawBlobPrefixes = Utilities::getArray($entries['BlobPrefix'] ?? []);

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
	 * @return string|null
	 */
	public function getPrefix(): ?string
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
	 * @return string|null
	 */
	public function getDelimiter(): ?string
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
	 * @return string|null
	 */
	public function getMarker(): ?string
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
	 * @return string|null
	 */
	public function getContainerName(): ?string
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
