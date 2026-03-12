<?php

namespace AzureOSS\Storage\Blob\Models;

class BlobPrefix
{
    private string $_name;

    /**
     * Gets blob name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->_name;
    }

    /**
     * Sets blob name.
     *
     * @param string $name value.
     */
    public function setName($name): void
    {
        $this->_name = $name;
    }
}
