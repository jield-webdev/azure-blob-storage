<?php

namespace AzureOSS\Storage\Blob\Models;

use AzureOSS\Storage\Common\Internal\Validate;

class DeleteBlobOptions extends BlobServiceOptions
{
	private ?string $_snapshot = null;

	private bool $_deleteSnaphotsOnly = false;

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

	/**
	 * Gets blob deleteSnaphotsOnly.
	 *
	 * @return bool
	 */
	public function getDeleteSnaphotsOnly(): bool
	{
		return $this->_deleteSnaphotsOnly;
	}

	/**
	 * Sets blob deleteSnaphotsOnly.
	 *
	 * @param bool $deleteSnaphotsOnly value.
	 */
	public function setDeleteSnaphotsOnly(bool $deleteSnaphotsOnly): void
	{
		Validate::isBoolean($deleteSnaphotsOnly);
		$this->_deleteSnaphotsOnly = $deleteSnaphotsOnly;
	}
}
