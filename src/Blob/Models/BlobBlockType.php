<?php

namespace AzureOSS\Storage\Blob\Models;

class BlobBlockType
{
    public const string COMMITTED_TYPE = 'Committed';

    public const string UNCOMMITTED_TYPE = 'Uncommitted';

    public const string LATEST_TYPE = 'Latest';

    /**
     * Validates the provided type.
     *
     * @param string $type The entry type.
     *
     * @internal
     *
     * @return bool
     */
    public static function isValid($type): bool
    {
        return match ($type) {
            self::COMMITTED_TYPE, self::LATEST_TYPE, self::UNCOMMITTED_TYPE => true,
            default => false,
        };
    }
}
