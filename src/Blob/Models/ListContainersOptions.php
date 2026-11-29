<?php

namespace AzureOSS\Storage\Blob\Models;

use AzureOSS\Storage\Common\Internal\Validate;
use AzureOSS\Storage\Common\LocationMode;
use AzureOSS\Storage\Common\MarkerContinuationTokenTrait;

class ListContainersOptions extends BlobServiceOptions
{
	use MarkerContinuationTokenTrait;

	private ?string $_prefix = null;

	private ?string $_maxResults = null;

	private bool $_includeMetadata = false;

	#[\Override]
	public function getLocationMode(): string
	{
		$location = $this->getLocation();
		return match ($location) {
			LocationMode::PRIMARY_ONLY, LocationMode::SECONDARY_ONLY => $location,
			default => parent::getLocationMode(),
		};
	}

	/**
	 * Gets prefix - filters the results to return only containers whose name
	 * begins with the specified prefix.
	 *
	 * @return string|null
	 */
	public function getPrefix(): ?string
	{
		return $this->_prefix;
	}

	/**
	 * Sets prefix - filters the results to return only containers whose name
	 * begins with the specified prefix.
	 *
	 * @param string $prefix value.
	 */
	public function setPrefix($prefix): void
	{
		Validate::canCastAsString($prefix, 'prefix');
		$this->_prefix = $prefix;
	}

	/**
	 * Gets max results which specifies the maximum number of containers to return.
	 * If the request does not specify maxresults, or specifies a value
	 * greater than 5,000, the server will return up to 5,000 items.
	 * If the parameter is set to a value less than or equal to zero,
	 * the server will return status code 400 (Bad Request).
	 *
	 * @return string|null
	 */
	public function getMaxResults(): ?string
	{
		return $this->_maxResults;
	}

	/**
	 * Sets max results which specifies the maximum number of containers to return.
	 * If the request does not specify maxresults, or specifies a value
	 * greater than 5,000, the server will return up to 5,000 items.
	 * If the parameter is set to a value less than or equal to zero,
	 * the server will return status code 400 (Bad Request).
	 *
	 * @param string $maxResults value.
	 */
	public function setMaxResults($maxResults): void
	{
		Validate::canCastAsString($maxResults, 'maxResults');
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
}
