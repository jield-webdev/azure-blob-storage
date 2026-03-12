<?php

namespace AzureOSS\Storage\Blob\Models;

class Block
{

    /**
     * Constructor.
     *
     * @param string $_blockId The ID of this block.
     * @param string $_type The type of the block.
     */
    public function __construct(private $_blockId = '', private $_type = '')
    {
    }

    /**
     * Sets the blockId.
     *
     * @param string $blockId The id of the block.
     */
    public function setBlockId($blockId): void
    {
        $this->_blockId = $blockId;
    }

    /**
     * Gets the blockId.
     *
     * @return string
     */
    public function getBlockId(): string
    {
        return $this->_blockId;
    }

    /**
     * Sets the type.
     *
     * @param string $type The type of the block.
     */
    public function setType($type): void
    {
        $this->_type = $type;
    }

    /**
     * Gets the type.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->_type;
    }
}
