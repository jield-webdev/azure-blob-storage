<?php

namespace AzureOSS\Storage\Blob\Models;

class CopyBlobOptions extends CopyBlobFromURLOptions
{
	private ?string $sourceSnapshot = null;

	/**
	 * Gets source snapshot.
	 *
	 * @return string|null
	 */
	public function getSourceSnapshot(): ?string
	{
		return $this->sourceSnapshot;
	}

	/**
	 * Sets source snapshot.
	 *
	 * @param string $sourceSnapshot value.
	 */
	public function setSourceSnapshot($sourceSnapshot): void
	{
		$this->sourceSnapshot = $sourceSnapshot;
	}
}
