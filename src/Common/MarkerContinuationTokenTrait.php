<?php

namespace AzureOSS\Storage\Common;

use AzureOSS\Storage\Common\Models\MarkerContinuationToken;

trait MarkerContinuationTokenTrait
{
	private ?MarkerContinuationToken $continuationToken = null;

	/**
	 * Setter for continuationToken
	 *
	 * @param MarkerContinuationToken|null $continuationToken the continuation
	 *                                                        token to be set.
	 */
	public function setContinuationToken(
		#[\SensitiveParameter]
		?MarkerContinuationToken $continuationToken = null,
	): void {
		$this->continuationToken = $continuationToken;
	}

	public function setMarker($marker): void
	{
		$this->continuationToken ??= new MarkerContinuationToken();
		$this->continuationToken->setNextMarker($marker);
	}

	/**
	 * Getter for continuationToken
	 *
	 * @return MarkerContinuationToken|null
	 */
	public function getContinuationToken(): ?MarkerContinuationToken
	{
		return $this->continuationToken;
	}

	/**
	 * Gets the next marker to list/query items.
	 *
	 * @return string|null
	 */
	public function getNextMarker(): ?string
	{
		return $this->continuationToken?->getNextMarker();
	}

	/**
	 * Gets for location for previous request.
	 *
	 * @return string|null
	 */
	public function getLocation(): ?string
	{
		return $this->continuationToken?->getLocation();
	}
}
