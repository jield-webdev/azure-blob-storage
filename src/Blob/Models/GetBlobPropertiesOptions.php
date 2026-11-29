<?php

namespace AzureOSS\Storage\Blob\Models;

class GetBlobPropertiesOptions extends BlobServiceOptions
{
	private ?string $_snapshot = null;

	/**
	 * Gets blob snapshot.
	 *
	 * @return string|null
	 */
	public function getSnapshot(): ?string
	{
		return $this->_snapshot;
	}

	/**
	 * Sets blob snapshot.
	 *
	 * @param string $snapshot value.
	 */
	public function setSnapshot($snapshot): void
	{
		$this->_snapshot = $snapshot;
	}
}
