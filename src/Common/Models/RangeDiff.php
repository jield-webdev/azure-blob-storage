<?php

namespace AzureOSS\Storage\Common\Models;

class RangeDiff extends Range
{
    /**
     * Constructor
     *
     * @param int  $start              the resource start value
     * @param int  $end                the resource end value
     * @param bool $isClearedPageRange true if the page range is a cleared range, false otherwise.
     */
    public function __construct($start, $end = null, private bool $isClearedPageRange = false)
    {
        parent::__construct($start, $end);
    }

    /**
     * True if the page range is a cleared range, false otherwise
     *
     * @return bool
     */
    public function isClearedPageRange(): bool
    {
        return $this->isClearedPageRange;
    }

    /**
     * Sets the isClearedPageRange property
     *
     * @param bool $isClearedPageRange
     *
     * @return void
     */
    public function setIsClearedPageRange(bool $isClearedPageRange): void
    {
        $this->isClearedPageRange = $isClearedPageRange;
    }
}
