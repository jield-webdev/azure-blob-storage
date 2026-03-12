<?php

namespace AzureOSS\Storage\Common\Models;

use AzureOSS\Storage\Common\Internal\Utilities;

class RetentionPolicy
{
    private bool $_enabled;

    private ?int $_days = null;

    /**
     * Creates object from $parsedResponse.
     *
     * @param array|null $parsedResponse XML response parsed into array.
     *
     * @return RetentionPolicy
     * @internal
     *
     */
    public static function create(?array $parsedResponse = null): RetentionPolicy
    {
        $result = new RetentionPolicy();
        $result->setEnabled(Utilities::toBoolean($parsedResponse['Enabled']));
        if ($result->getEnabled()) {
            $result->setDays((int) ($parsedResponse['Days']));
        }

        return $result;
    }

    /**
     * Gets enabled.
     *
     * @return bool
     */
    public function getEnabled(): bool
    {
        return $this->_enabled;
    }

    /**
     * Sets enabled.
     *
     * @param bool $enabled value to use.
     */
    public function setEnabled($enabled): void
    {
        $this->_enabled = $enabled;
    }

    /**
     * Gets days field.
     *
     * @return int
     */
    public function getDays(): int
    {
        return $this->_days;
    }

    /**
     * Sets days field.
     *
     * @param int $days value to use.
     */
    public function setDays($days): void
    {
        $this->_days = $days;
    }

    /**
     * Converts this object to array with XML tags
     *
     * @internal
     *
     * @return array
     */
    public function toArray(): array
    {
        $array = ['Enabled' => Utilities::booleanToString($this->_enabled)];
        if ($this->_days !== null) {
            $array['Days'] = (string) ($this->_days);
        }

        return $array;
    }
}
