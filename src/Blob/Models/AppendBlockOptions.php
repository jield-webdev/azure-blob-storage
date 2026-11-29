<?php

namespace AzureOSS\Storage\Blob\Models;

class AppendBlockOptions extends BlobServiceOptions
{
	private ?string $contentMD5 = null;

	private ?int $maxBlobSize = null;

	private ?int $appendPosition = null;

	/**
	 * Gets block contentMD5.
	 *
	 * @return string|null
	 */
	public function getContentMD5(): ?string
	{
		return $this->contentMD5;
	}

	/**
	 * Sets block contentMD5.
	 *
	 * @param string $contentMD5 value.
	 */
	public function setContentMD5($contentMD5): void
	{
		$this->contentMD5 = $contentMD5;
	}

	/**
	 * Gets the max length in bytes allowed for the append blob to grow to.
	 *
	 * @return int|null
	 */
	public function getMaxBlobSize(): ?int
	{
		return $this->maxBlobSize;
	}

	/**
	 * Sets the max length in bytes allowed for the append blob to grow to.
	 *
	 * @param int $maxBlobSize value.
	 */
	public function setMaxBlobSize($maxBlobSize): void
	{
		$this->maxBlobSize = $maxBlobSize;
	}

	/**
	 * Gets append blob appendPosition.
	 *
	 * @return int|null
	 */
	public function getAppendPosition(): ?int
	{
		return $this->appendPosition;
	}

	/**
	 * Sets append blob appendPosition.
	 *
	 * @param int $appendPosition value.
	 */
	public function setAppendPosition($appendPosition): void
	{
		$this->appendPosition = $appendPosition;
	}
}
