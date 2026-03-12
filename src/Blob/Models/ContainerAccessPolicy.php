<?php

namespace AzureOSS\Storage\Blob\Models;

use AzureOSS\Storage\Blob\Internal\BlobResources;
use AzureOSS\Storage\Common\Models\AccessPolicy;

class ContainerAccessPolicy extends AccessPolicy
{
    /**
     * Get the valid permissions for the given resource.
     *
     * @return array
     */
    protected static function getResourceValidPermissions(): array
    {
        return BlobResources::ACCESS_PERMISSIONS[BlobResources::RESOURCE_TYPE_CONTAINER];
    }

    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct(BlobResources::RESOURCE_TYPE_CONTAINER);
    }
}
