<?php

namespace AzureOSS\Storage\Blob\Models;

use AzureOSS\Storage\Common\Internal\Validate;
use AzureOSS\Storage\Common\Models\Range;

class GetBlobOptions extends BlobServiceOptions
{
    private string $snapshot;

    private Range $range;

    private bool $rangeGetContentMD5;

    /**
     * Gets blob snapshot.
     *
     * @return string
     */
    public function getSnapshot(): string
    {
        return $this->snapshot;
    }

    /**
     * Sets blob snapshot.
     *
     * @param string $snapshot value.
     */
    public function setSnapshot($snapshot): void
    {
        $this->snapshot = $snapshot;
    }

    /**
     * Gets Blob range.
     *
     * @return Range
     */
    public function getRange(): Range
    {
        return $this->range;
    }

    /**
     * Sets Blob range.
     *
     * @param Range $range value.
     */
    public function setRange(Range $range): void
    {
        $this->range = $range;
    }

    /**
     * Gets rangeGetContentMD5
     *
     * @return bool
     */
    public function getRangeGetContentMD5(): bool
    {
        return $this->rangeGetContentMD5;
    }

    /**
     * Sets rangeGetContentMD5
     *
     * @param bool $rangeGetContentMD5 value
     */
    public function setRangeGetContentMD5($rangeGetContentMD5): void
    {
        Validate::isBoolean($rangeGetContentMD5);
        $this->rangeGetContentMD5 = $rangeGetContentMD5;
    }
}
