<?php

namespace AzureOSS\Storage\Blob\Models;

class GetContainerACLResult
{
    private ContainerACL $containerACL;

    private \DateTime $lastModified;

    private string $etag;

    /**
     * Parses the given array into signed identifiers
     *
     * @param string    $publicAccess container public access
     * @param string    $etag         container etag
     * @param \DateTime $lastModified last modification date
     * @param array|null $parsed       parsed response into array
     *                                representation
     *
     * @return self
     * @internal
     *
     */
    public static function create(
        $publicAccess,
        $etag,
        \DateTime $lastModified,
        ?array $parsed = null,
    ): GetContainerACLResult
    {
        $result = new self();
        $result->setETag($etag);
        $result->setLastModified($lastModified);

        $acl = ContainerACL::create($publicAccess, $parsed);
        $result->setContainerAcl($acl);

        return $result;
    }

    /**
     * Gets container ACL
     *
     * @return ContainerACL
     */
    public function getContainerAcl(): ContainerACL
    {
        return $this->containerACL;
    }

    /**
     * Sets container ACL
     *
     * @param ContainerACL $containerACL value.
     */
    protected function setContainerAcl(ContainerACL $containerACL): void
    {
        $this->containerACL = $containerACL;
    }

    /**
     * Gets container lastModified.
     *
     * @return \DateTime
     */
    public function getLastModified(): \DateTime
    {
        return $this->lastModified;
    }

    /**
     * Sets container lastModified.
     *
     * @param \DateTime $lastModified value.
     */
    protected function setLastModified(\DateTime $lastModified): void
    {
        $this->lastModified = $lastModified;
    }

    /**
     * Gets container etag.
     *
     * @return string
     */
    public function getETag(): string
    {
        return $this->etag;
    }

    /**
     * Sets container etag.
     *
     * @param string $etag value.
     */
    protected function setETag($etag): void
    {
        $this->etag = $etag;
    }
}
