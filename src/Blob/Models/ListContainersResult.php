<?php

namespace AzureOSS\Storage\Blob\Models;

use AzureOSS\Storage\Blob\Internal\BlobResources as Resources;
use AzureOSS\Storage\Common\Internal\Utilities;
use AzureOSS\Storage\Common\MarkerContinuationTokenTrait;
use AzureOSS\Storage\Common\Models\MarkerContinuationToken;

class ListContainersResult
{
	use MarkerContinuationTokenTrait;

	private array $containers = [];

	private ?string $prefix = null;

	private ?string $marker = null;

	private ?string $maxResults = null;

	private ?string $accountName = null;

	/**
	 * Creates ListBlobResult object from parsed XML response.
	 *
	 * @param array  $parsedResponse XML response parsed into array.
	 * @param string $location       Contains the location for the previous
	 *                               request.
	 *
	 * @internal
	 *
	 * @return ListContainersResult
	 */
	public static function create(array $parsedResponse, $location = ''): ListContainersResult
	{
		// SimpleXML represents empty elements as empty arrays.
		$parsedResponse = array_filter($parsedResponse, static fn($value): bool => $value !== []);
		$result = new ListContainersResult();
		$serviceEndpoint = Utilities::tryGetKeysChainValue(
			$parsedResponse,
			Resources::XTAG_ATTRIBUTES,
			Resources::XTAG_SERVICE_ENDPOINT,
		);
		$baseUrl = '';
		if (is_string($serviceEndpoint)) {
			$result->setAccountName(Utilities::tryParseAccountNameFromUrl($serviceEndpoint));
			$baseUrl = rtrim($serviceEndpoint, '/') . '/';
		}
		$result->setPrefix(Utilities::tryGetValue(
			$parsedResponse,
			Resources::QP_PREFIX,
		));
		$result->setMarker(Utilities::tryGetValue(
			$parsedResponse,
			Resources::QP_MARKER,
		));

		$nextMarker = Utilities::tryGetValue($parsedResponse, Resources::QP_NEXT_MARKER);

		if (is_string($nextMarker) && $nextMarker !== '') {
			$result->setContinuationToken(
				new MarkerContinuationToken(
					$nextMarker,
					$location,
				),
			);
		}

		$result->setMaxResults(Utilities::tryGetValue(
			$parsedResponse,
			Resources::QP_MAX_RESULTS,
		));
		$containers = [];
		$rawContainer = Utilities::getArray($parsedResponse['Containers']['Container'] ?? []);

		foreach ($rawContainer as $value) {
			$container = new Container();
			$container->setName($value['Name']);
			$container->setUrl($baseUrl . $value['Name']);
			$container->setMetadata(
				Utilities::tryGetValue($value, Resources::QP_METADATA, []),
			);
			$properties = new ContainerProperties();
			$date = $value['Properties']['Last-Modified'];
			$date = Utilities::rfc1123ToDateTime($date);
			$properties->setLastModified($date);
			$properties->setETag(Utilities::tryGetValueInsensitive(Resources::ETAG, $value['Properties']));

			if (array_key_exists('LeaseStatus', $value['Properties'])) {
				$properties->setLeaseStatus($value['Properties']['LeaseStatus']);
			}

			if (array_key_exists('LeaseState', $value['Properties'])) {
				$properties->setLeaseState($value['Properties']['LeaseState']);
			}

			if (array_key_exists('LeaseDuration', $value['Properties'])) {
				$properties->setLeaseDuration($value['Properties']['LeaseDuration']);
			}

			if (array_key_exists('PublicAccess', $value['Properties'])) {
				$properties->setPublicAccess($value['Properties']['PublicAccess']);
			}

			$container->setProperties($properties);
			$containers[] = $container;
		}

		$result->setContainers($containers);
		return $result;
	}

	/**
	 * Sets containers.
	 *
	 * @param array $containers list of containers.
	 */
	protected function setContainers(array $containers): void
	{
		$this->containers = [];
		foreach ($containers as $container) {
			$this->containers[] = clone $container;
		}
	}

	/**
	 * Gets containers.
	 *
	 * @return Container[]
	 */
	public function getContainers(): array
	{
		return $this->containers;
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
	 * @return string|null
	 */
	public function getMaxResults(): ?string
	{
		return $this->maxResults;
	}

	/**
	 * Sets max results.
	 *
	 * @param string $maxResults value.
	 */
	protected function setMaxResults($maxResults): void
	{
		$this->maxResults = $maxResults;
	}

	/**
	 * Gets account name.
	 *
	 * @return string|null
	 */
	public function getAccountName(): ?string
	{
		return $this->accountName;
	}

	/**
	 * Sets account name.
	 *
	 * @param string $accountName value.
	 */
	protected function setAccountName($accountName): void
	{
		$this->accountName = $accountName;
	}
}
