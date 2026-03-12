<?php

namespace AzureOSS\Storage\Blob\Internal;

use AzureOSS\Storage\Blob\Models as BlobModels;
use AzureOSS\Storage\Blob\Models\AppendBlockOptions;
use AzureOSS\Storage\Blob\Models\AppendBlockResult;
use AzureOSS\Storage\Blob\Models\BlobServiceOptions;
use AzureOSS\Storage\Blob\Models\Block;
use AzureOSS\Storage\Blob\Models\BlockList;
use AzureOSS\Storage\Blob\Models\CommitBlobBlocksOptions;
use AzureOSS\Storage\Blob\Models\ContainerACL;
use AzureOSS\Storage\Blob\Models\CopyBlobFromURLOptions;
use AzureOSS\Storage\Blob\Models\CopyBlobOptions;
use AzureOSS\Storage\Blob\Models\CopyBlobResult;
use AzureOSS\Storage\Blob\Models\CreateBlobBlockOptions;
use AzureOSS\Storage\Blob\Models\CreateBlobOptions;
use AzureOSS\Storage\Blob\Models\CreateBlobPagesOptions;
use AzureOSS\Storage\Blob\Models\CreateBlobPagesResult;
use AzureOSS\Storage\Blob\Models\CreateBlobSnapshotOptions;
use AzureOSS\Storage\Blob\Models\CreateBlobSnapshotResult;
use AzureOSS\Storage\Blob\Models\CreateBlockBlobOptions;
use AzureOSS\Storage\Blob\Models\CreateContainerOptions;
use AzureOSS\Storage\Blob\Models\CreatePageBlobFromContentOptions;
use AzureOSS\Storage\Blob\Models\CreatePageBlobOptions;
use AzureOSS\Storage\Blob\Models\DeleteBlobOptions;
use AzureOSS\Storage\Blob\Models\GetBlobMetadataOptions;
use AzureOSS\Storage\Blob\Models\GetBlobMetadataResult;
use AzureOSS\Storage\Blob\Models\GetBlobOptions;
use AzureOSS\Storage\Blob\Models\GetBlobPropertiesOptions;
use AzureOSS\Storage\Blob\Models\GetBlobPropertiesResult;
use AzureOSS\Storage\Blob\Models\GetBlobResult;
use AzureOSS\Storage\Blob\Models\GetContainerACLResult;
use AzureOSS\Storage\Blob\Models\GetContainerPropertiesResult;
use AzureOSS\Storage\Blob\Models\LeaseResult;
use AzureOSS\Storage\Blob\Models\ListBlobBlocksOptions;
use AzureOSS\Storage\Blob\Models\ListBlobBlocksResult;
use AzureOSS\Storage\Blob\Models\ListBlobsOptions;
use AzureOSS\Storage\Blob\Models\ListBlobsResult;
use AzureOSS\Storage\Blob\Models\ListContainersOptions;
use AzureOSS\Storage\Blob\Models\ListContainersResult;
use AzureOSS\Storage\Blob\Models\ListPageBlobRangesDiffResult;
use AzureOSS\Storage\Blob\Models\ListPageBlobRangesOptions;
use AzureOSS\Storage\Blob\Models\ListPageBlobRangesResult;
use AzureOSS\Storage\Blob\Models\PutBlobResult;
use AzureOSS\Storage\Blob\Models\SetBlobMetadataResult;
use AzureOSS\Storage\Blob\Models\SetBlobPropertiesOptions;
use AzureOSS\Storage\Blob\Models\SetBlobPropertiesResult;
use AzureOSS\Storage\Blob\Models\SetBlobTierOptions;
use AzureOSS\Storage\Blob\Models\UndeleteBlobOptions;
use AzureOSS\Storage\Common\Models\Range;
use AzureOSS\Storage\Common\Models\GetServicePropertiesResult;
use AzureOSS\Storage\Common\Models\GetServiceStatsResult;
use AzureOSS\Storage\Common\Models\ServiceOptions;
use AzureOSS\Storage\Common\Models\ServiceProperties;
use GuzzleHttp\Promise\PromiseInterface;
use Psr\Http\Message\StreamInterface;

interface IBlob
{
    /**
     * Gets the properties of the service.
     *
     * @param ServiceOptions|null $options optional service options.
     *
     * @return GetServicePropertiesResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/hh452239.aspx
     */
    public function getServiceProperties(?ServiceOptions $options = null): GetServicePropertiesResult;

    /**
     * Creates promise to get the properties of the service.
     *
     * @param ServiceOptions|null $options The optional parameters.
     *
     * @return \GuzzleHttp\Promise\PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/hh452239.aspx
     */
    public function getServicePropertiesAsync(?ServiceOptions $options = null): PromiseInterface;

    /**
     * Sets the properties of the service.
     *
     * @param ServiceProperties $serviceProperties new service properties
     * @param ServiceOptions|null $options optional parameters
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/hh452235.aspx
     */
    public function setServiceProperties(
        ServiceProperties $serviceProperties,
        ?ServiceOptions $options = null,
    );

    /**
     * Retieves statistics related to replication for the service. The operation
     * will only be sent to secondary location endpoint.
     *
     * @param ServiceOptions|null $options The options this operation sends with.
     *
     * @return GetServiceStatsResult
     *
     * @see https://docs.microsoft.com/en-us/rest/api/storageservices/get-blob-service-stats
     */
    public function getServiceStats(?ServiceOptions $options = null): GetServiceStatsResult;

    /**
     * Creates promise that retrieves statistics related to replication for the
     * service. The operation will only be sent to secondary location endpoint.
     *
     * @param ServiceOptions|null $options The options this operation sends with.
     *
     * @return \GuzzleHttp\Promise\PromiseInterface
     *
     * @see  https://docs.microsoft.com/en-us/rest/api/storageservices/get-blob-service-stats
     */
    public function getServiceStatsAsync(?ServiceOptions $options = null): PromiseInterface;

    /**
     * Creates the promise to set the properties of the service.
     *
     * It's recommended to use getServiceProperties, alter the returned object and
     * then use setServiceProperties with this altered object.
     *
     * @param ServiceProperties $serviceProperties new service properties.
     * @param ServiceOptions|null $options optional parameters
     *
     * @return \GuzzleHttp\Promise\PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/hh452235.aspx
     */
    public function setServicePropertiesAsync(
        ServiceProperties $serviceProperties,
        ?ServiceOptions $options = null,
    ): PromiseInterface;

    /**
     * Lists all of the containers in the given storage account.
     *
     * @param ListContainersOptions|null $options optional parameters
     *
     * @return ListContainersResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179352.aspx
     */
    public function listContainers(?BlobModels\ListContainersOptions $options = null): ListContainersResult;

    /**
     * Create a promise for lists all of the containers in the given
     * storage account.
     *
     * @param ListContainersOptions|null $options The optional parameters.
     *
     * @return PromiseInterface
     */
    public function listContainersAsync(
        ?BlobModels\ListContainersOptions $options = null,
    ): PromiseInterface;

    /**
     * Creates a new container in the given storage account.
     *
     * @param string $container name
     * @param CreateContainerOptions|null $options optional parameters
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179468.aspx
     */
    public function createContainer(
        $container,
        ?BlobModels\CreateContainerOptions $options = null,
    );

    /**
     * Creates a new container in the given storage account.
     *
     * @param string $container The container name.
     * @param CreateContainerOptions|null $options The optional parameters.
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179468.aspx
     */
    public function createContainerAsync(
        $container,
        ?BlobModels\CreateContainerOptions $options = null,
    ): PromiseInterface;

    /**
     * Creates a new container in the given storage account.
     *
     * @param string $container name
     * @param ?BlobModels\BlobServiceOptions $options optional parameters
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179408.aspx
     */
    public function deleteContainer(
        $container,
        ?BlobModels\BlobServiceOptions $options = null,
    );

    /**
     * Create a promise for deleting a container.
     *
     * @param string $container name of the container
     * @param ?BlobModels\BlobServiceOptions $options optional parameters
     *
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function deleteContainerAsync(
        $container,
        ?BlobModels\BlobServiceOptions $options = null,
    ): PromiseInterface;

    /**
     * Returns all properties and metadata on the container.
     *
     * @param string $container name
     * @param ?BlobModels\BlobServiceOptions $options optional parameters
     *
     * @return BlobModels\GetContainerPropertiesResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179370.aspx
     */
    public function getContainerProperties(
        $container,
        ?BlobModels\BlobServiceOptions $options = null,
    ): GetContainerPropertiesResult;

    /**
     * Create promise to return all properties and metadata on the container.
     *
     * @param string $container name
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179370.aspx
     */
    public function getContainerPropertiesAsync(
        $container,
        ?BlobModels\BlobServiceOptions $options = null,
    ): PromiseInterface;

    /**
     * Returns only user-defined metadata for the specified container.
     *
     * @param string $container name
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @return GetContainerPropertiesResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/ee691976.aspx
     */
    public function getContainerMetadata(
        $container,
        ?BlobModels\BlobServiceOptions $options = null,
    ): GetContainerPropertiesResult;

    /**
     * Create promise to return only user-defined metadata for the specified
     * container.
     *
     * @param string $container name
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/ee691976.aspx
     */
    public function getContainerMetadataAsync(
        $container,
        ?BlobModels\BlobServiceOptions $options = null,
    ): PromiseInterface;

    /**
     * Gets the access control list (ACL) and any container-level access policies
     * for the container.
     *
     * @param string $container name
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @return GetContainerACLResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179469.aspx
     */
    public function getContainerAcl(
        $container,
        ?BlobModels\BlobServiceOptions $options = null,
    ): GetContainerACLResult;

    /**
     * Creates the promise to get the access control list (ACL) and any
     * container-level access policies for the container.
     *
     * @param string $container The container name.
     * @param BlobServiceOptions|null $options The optional parameters.
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179469.aspx
     */
    public function getContainerAclAsync(
        $container,
        ?BlobModels\BlobServiceOptions $options = null,
    ): PromiseInterface;

    /**
     * Sets the ACL and any container-level access policies for the container.
     *
     * @param string $container name
     * @param ContainerACL $acl access control list for container
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179391.aspx
     */
    public function setContainerAcl(
        $container,
        BlobModels\ContainerACL $acl,
        ?BlobModels\BlobServiceOptions $options = null,
    );

    /**
     * Creates promise to set the ACL and any container-level access policies
     * for the container.
     *
     * @param string $container name
     * @param ContainerACL $acl access control list for container
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179391.aspx
     */
    public function setContainerAclAsync(
        $container,
        BlobModels\ContainerACL $acl,
        ?BlobModels\BlobServiceOptions $options = null,
    ): PromiseInterface;

    /**
     * Sets metadata headers on the container.
     *
     * @param string $container name
     * @param array $metadata metadata key/value pair.
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179362.aspx
     */
    public function setContainerMetadata(
        $container,
        array $metadata,
        ?BlobModels\BlobServiceOptions $options = null,
    );

    /**
     * Sets metadata headers on the container.
     *
     * @param string $container name
     * @param array $metadata metadata key/value pair.
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179362.aspx
     */
    public function setContainerMetadataAsync(
        $container,
        array $metadata,
        ?BlobModels\BlobServiceOptions $options = null,
    ): PromiseInterface;

    /**
     * Lists all of the blobs in the given container.
     *
     * @param string $container name
     * @param ListBlobsOptions|null $options optional parameters
     *
     * @return ListBlobsResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd135734.aspx
     */
    public function listBlobs(
        $container,
        ?BlobModels\ListBlobsOptions $options = null,
    ): ListBlobsResult;

    /**
     * Creates promise to list all of the blobs in the given container.
     *
     * @param string $container The container name.
     * @param ListBlobsOptions|null $options The optional parameters.
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd135734.aspx
     */
    public function listBlobsAsync(
        $container,
        ?BlobModels\ListBlobsOptions $options = null,
    ): PromiseInterface;

    /**
     * Creates a new page blob. Note that calling createPageBlob to create a page
     * blob only initializes the blob.
     * To add content to a page blob, call createBlobPages method.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param int $length specifies the maximum size
     *                                                    for the page blob, up to 1 TB. The page blob size must be aligned to
     *                                                    a 512-byte boundary.
     * @param CreatePageBlobOptions|null $options optional parameters
     *
     * @return PutBlobResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179451.aspx
     */
    public function createPageBlob(
        $container,
        $blob,
        $length,
        ?BlobModels\CreatePageBlobOptions $options = null,
    ): PutBlobResult;

    /**
     * Creates promise to create a new page blob. Note that calling
     * createPageBlob to create a page blob only initializes the blob.
     * To add content to a page blob, call createBlobPages method.
     *
     * @param string $container The container name.
     * @param string $blob The blob name.
     * @param int $length Specifies the maximum size
     *                                                    for the page blob, up to
     *                                                    1 TB. The page blob size
     *                                                    must be aligned to a
     *                                                    512-byte boundary.
     * @param CreatePageBlobOptions|null $options The optional parameters.
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179451.aspx
     */
    public function createPageBlobAsync(
        $container,
        $blob,
        $length,
        ?BlobModels\CreatePageBlobOptions $options = null,
    ): PromiseInterface;

    /**
     * Create a new append blob.
     * If the blob already exists on the service, it will be overwritten.
     *
     * @param string $container The container name.
     * @param string $blob The blob name.
     * @param CreateBlobOptions|null $options The optional parameters.
     *
     * @return PutBlobResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179451.aspx
     */
    public function createAppendBlob(
        $container,
        $blob,
        ?BlobModels\CreateBlobOptions $options = null,
    ): PutBlobResult;

    /**
     * Creates promise to create a new append blob.
     * If the blob already exists on the service, it will be overwritten.
     *
     * @param string $container The container name.
     * @param string $blob The blob name.
     * @param CreateBlobOptions|null $options The optional parameters.
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179451.aspx
     */
    public function createAppendBlobAsync(
        $container,
        $blob,
        ?BlobModels\CreateBlobOptions $options = null,
    ): PromiseInterface;

    /**
     * Creates a new block blob or updates the content of an existing block blob.
     * Updating an existing block blob overwrites any existing metadata on the blob.
     * Partial updates are not supported with createBlockBlob; the content of the
     * existing blob is overwritten with the content of the new blob. To perform a
     * partial update of the content of a block blob, use the createBlockList method.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param resource|StreamInterface|string $content content of the blob
     * @param CreateBlockBlobOptions|null $options optional parameters
     *
     * @return PutBlobResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179451.aspx
     */
    public function createBlockBlob(
        $container,
        $blob,
        $content,
        ?BlobModels\CreateBlockBlobOptions $options = null,
    ): PutBlobResult;

    /**
     * Creates a promise to create a new block blob or updates the content of
     * an existing block blob.
     *
     * Updating an existing block blob overwrites any existing metadata on the blob.
     * Partial updates are not supported with createBlockBlob the content of the
     * existing blob is overwritten with the content of the new blob. To perform a
     * partial update of the content of a block blob, use the createBlockList
     * method.
     *
     * @param string $container The name of the container.
     * @param string $blob The name of the blob.
     * @param resource|StreamInterface|string $content The content of the blob.
     * @param CreateBlockBlobOptions|null $options The optional parameters.
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179451.aspx
     */
    public function createBlockBlobAsync(
        $container,
        $blob,
        $content,
        ?BlobModels\CreateBlockBlobOptions $options = null,
    ): PromiseInterface;

    /**
     * Create a new page blob and upload the content to the page blob.
     *
     * @param string $container The name of the container.
     * @param string $blob The name of the blob.
     * @param int $length The length of the blob.
     * @param resource|StreamInterface|string $content The content of the blob.
     * @param CreatePageBlobFromContentOptions|null $options
     * @return GetBlobPropertiesResult
     *
     * @see https://docs.microsoft.com/en-us/rest/api/storageservices/fileservices/get-blob-properties
     */
    public function createPageBlobFromContent(
        $container,
        $blob,
        $length,
        $content,
        ?BlobModels\CreatePageBlobFromContentOptions $options = null,
    ): GetBlobPropertiesResult;

    /**
     * Creates a promise to create a new page blob and upload the content
     * to the page blob.
     *
     * @param string $container The name of the container.
     * @param string $blob The name of the blob.
     * @param int $length The length of the blob.
     * @param resource|StreamInterface|string $content The content of the blob.
     * @param CreatePageBlobFromContentOptions|null $options
     * @return PromiseInterface
     *
     * @see https://docs.microsoft.com/en-us/rest/api/storageservices/fileservices/get-blob-properties
     */
    public function createPageBlobFromContentAsync(
        $container,
        $blob,
        $length,
        $content,
        ?BlobModels\CreatePageBlobFromContentOptions $options = null,
    ): PromiseInterface;

    /**
     * Clears a range of pages from the blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param Range $range Can be up to the value
     *                                                     of the blob's full size.
     * @param CreateBlobPagesOptions|null $options optional parameters
     *
     * @return CreateBlobPagesResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/ee691975.aspx
     */
    public function clearBlobPages(
        $container,
        $blob,
        Range $range,
        ?BlobModels\CreateBlobPagesOptions $options = null,
    ): CreateBlobPagesResult;

    /**
     * Creates promise to clear a range of pages from the blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param Range $range Can be up to the value
     *                                                     of the blob's full size.
     *                                                     Note that ranges must be
     *                                                     aligned to 512 (0-511,
     *                                                     512-1023)
     * @param CreateBlobPagesOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/ee691975.aspx
     */
    public function clearBlobPagesAsync(
        $container,
        $blob,
        Range $range,
        ?BlobModels\CreateBlobPagesOptions $options = null,
    ): PromiseInterface;

    /**
     * Creates a range of pages to a page blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param Range $range Can be up to 4 MB in size
     * @param string $content the blob contents
     * @param CreateBlobPagesOptions|null $options optional parameters
     *
     * @return CreateBlobPagesResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/ee691975.aspx
     */
    public function createBlobPages(
        $container,
        $blob,
        Range $range,
        $content,
        ?BlobModels\CreateBlobPagesOptions $options = null,
    ): CreateBlobPagesResult;

    /**
     * Creates promise to create a range of pages to a page blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param Range $range Can be up to 4 MB in
     *                                                     size. Note that ranges
     *                                                     must be aligned to 512
     *                                                     (0-511, 512-1023)
     * @param resource|StreamInterface|string $content the blob contents.
     * @param CreateBlobPagesOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/ee691975.aspx
     */
    public function createBlobPagesAsync(
        $container,
        $blob,
        Range $range,
        $content,
        ?BlobModels\CreateBlobPagesOptions $options = null,
    ): PromiseInterface;

    /**
     * Creates a new block to be committed as part of a block blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param string $blockId must be less than or equal to
     *                                                     64 bytes in size. For a given blob, the length of the value specified for the
     *                                                     blockid parameter must be the same size for each block.
     * @param string $content the blob block contents
     * @param CreateBlobBlockOptions|null $options optional parameters
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd135726.aspx
     */
    public function createBlobBlock(
        $container,
        $blob,
        $blockId,
        $content,
        ?BlobModels\CreateBlobBlockOptions $options = null,
    );

    /**
     * Creates a new block to be committed as part of a block blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param string $blockId must be less than or
     *                                                     equal to 64 bytes in
     *                                                     size. For a given
     *                                                     blob, the length of
     *                                                     the value specified
     *                                                     for the blockid
     *                                                     parameter must
     *                                                     be the same size for
     *                                                     each block.
     * @param resource|StreamInterface|string $content the blob block contents
     * @param CreateBlobBlockOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd135726.aspx
     */
    public function createBlobBlockAsync(
        $container,
        $blob,
        $blockId,
        $content,
        ?BlobModels\CreateBlobBlockOptions $options = null,
    ): PromiseInterface;

    /**
     * Commits a new block of data to the end of an existing append blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param resource|StreamInterface|string $content the blob block contents
     * @param AppendBlockOptions|null $options optional parameters
     *
     * @return AppendBlockResult
     *
     * @see https://docs.microsoft.com/en-us/rest/api/storageservices/fileservices/append-block
     */
    public function appendBlock(
        $container,
        $blob,
        $content,
        ?BlobModels\AppendBlockOptions $options = null,
    ): AppendBlockResult;

    /**
     * Creates promise to commit a new block of data to the end of an existing append blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param resource|StreamInterface|string $content the blob block contents
     * @param AppendBlockOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see https://docs.microsoft.com/en-us/rest/api/storageservices/fileservices/append-block
     */
    public function appendBlockAsync(
        $container,
        $blob,
        $content,
        ?BlobModels\AppendBlockOptions $options = null,
    ): PromiseInterface;

    /**
     * This method writes a blob by specifying the list of block IDs that make up the
     * blob. In order to be written as part of a blob, a block must have been
     * successfully written to the server in a prior createBlobBlock method.
     *
     * You can call Put Block List to update a blob by uploading only those blocks
     * that have changed, then committing the new and existing blocks together.
     * You can do this by specifying whether to commit a block from the committed
     * block list or from the uncommitted block list, or to commit the most recently
     * uploaded version of the block, whichever list it may belong to.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param Block[]|BlockList $blockList the block list entries
     * @param CommitBlobBlocksOptions|null $options optional parameters
     *
     * @return PutBlobResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179467.aspx
     */
    public function commitBlobBlocks(
        $container,
        $blob,
        $blockList,
        ?BlobModels\CommitBlobBlocksOptions $options = null,
    ): PutBlobResult;

    /**
     * This method writes a blob by specifying the list of block IDs that make up the
     * blob. In order to be written as part of a blob, a block must have been
     * successfully written to the server in a prior createBlobBlock method.
     *
     * You can call Put Block List to update a blob by uploading only those blocks
     * that have changed, then committing the new and existing blocks together.
     * You can do this by specifying whether to commit a block from the committed
     * block list or from the uncommitted block list, or to commit the most recently
     * uploaded version of the block, whichever list it may belong to.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param Block[]|BlockList $blockList the block list
     *                                                           entries
     * @param CommitBlobBlocksOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179467.aspx
     */
    public function commitBlobBlocksAsync(
        $container,
        $blob,
        $blockList,
        ?BlobModels\CommitBlobBlocksOptions $options = null,
    ): PromiseInterface;

    /**
     * Retrieves the list of blocks that have been uploaded as part of a block blob.
     *
     * There are two block lists maintained for a blob:
     * 1) Committed Block List: The list of blocks that have been successfully
     *    committed to a given blob with commitBlobBlocks.
     * 2) Uncommitted Block List: The list of blocks that have been uploaded for a
     *    blob using Put Block (REST API), but that have not yet been committed.
     *    These blocks are stored in Windows Azure in association with a blob, but do
     *    not yet form part of the blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param ListBlobBlocksOptions|null $options optional parameters
     *
     * @return ListBlobBlocksResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179400.aspx
     */
    public function listBlobBlocks(
        $container,
        $blob,
        ?BlobModels\ListBlobBlocksOptions $options = null,
    ): ListBlobBlocksResult;

    /**
     * Creates promise to retrieve the list of blocks that have been uploaded as
     * part of a block blob.
     *
     * There are two block lists maintained for a blob:
     * 1) Committed Block List: The list of blocks that have been successfully
     *    committed to a given blob with commitBlobBlocks.
     * 2) Uncommitted Block List: The list of blocks that have been uploaded for a
     *    blob using Put Block (REST API), but that have not yet been committed.
     *    These blocks are stored in Windows Azure in association with a blob, but do
     *    not yet form part of the blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param ListBlobBlocksOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179400.aspx
     */
    public function listBlobBlocksAsync(
        $container,
        $blob,
        ?BlobModels\ListBlobBlocksOptions $options = null,
    ): PromiseInterface;

    /**
     * Returns all properties and metadata on the blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param GetBlobPropertiesOptions|null $options optional parameters
     *
     * @return GetBlobPropertiesResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179394.aspx
     */
    public function getBlobProperties(
        $container,
        $blob,
        ?BlobModels\GetBlobPropertiesOptions $options = null,
    ): GetBlobPropertiesResult;

    /**
     * Creates promise to return all properties and metadata on the blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param GetBlobPropertiesOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179394.aspx
     */
    public function getBlobPropertiesAsync(
        $container,
        $blob,
        ?BlobModels\GetBlobPropertiesOptions $options = null,
    ): PromiseInterface;

    /**
     * Returns all properties and metadata on the blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param GetBlobMetadataOptions|null $options optional parameters
     *
     * @return GetBlobMetadataResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179350.aspx
     */
    public function getBlobMetadata(
        $container,
        $blob,
        ?BlobModels\GetBlobMetadataOptions $options = null,
    ): GetBlobMetadataResult;

    /**
     * Creates promise to return all properties and metadata on the blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param GetBlobMetadataOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179350.aspx
     */
    public function getBlobMetadataAsync(
        $container,
        $blob,
        ?BlobModels\GetBlobMetadataOptions $options = null,
    ): PromiseInterface;

    /**
     * Returns a list of active page ranges for a page blob. Active page ranges are
     * those that have been populated with data.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param ListPageBlobRangesOptions|null $options optional parameters
     *
     * @return ListPageBlobRangesResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/ee691973.aspx
     */
    public function listPageBlobRanges(
        $container,
        $blob,
        ?BlobModels\ListPageBlobRangesOptions $options = null,
    ): ListPageBlobRangesResult;

    /**
     * Creates promise to return a list of active page ranges for a page blob.
     * Active page ranges are those that have been populated with data.
     *
     * @param string $container name of the
     *                                                        container
     * @param string $blob name of the blob
     * @param ListPageBlobRangesOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/ee691973.aspx
     */
    public function listPageBlobRangesAsync(
        $container,
        $blob,
        ?BlobModels\ListPageBlobRangesOptions $options = null,
    ): PromiseInterface;

    /**
     * Returns a list of page ranges that have been updated or cleared.
     *
     * Returns a list of page ranges that have been updated or cleared since
     * the snapshot specified by `previousSnapshotTime`. Gets all of the page
     * ranges by default, or only the page ranges over a specific range of
     * bytes if `rangeStart` and `rangeEnd` in the `options` are specified.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param string $previousSnapshotTime previous snapshot time
     *                                                                   for comparison which
     *                                                                   should be prior to the
     *                                                                   snapshot time defined
     *                                                                   in `options`
     * @param ListPageBlobRangesOptions|null $options optional parameters
     *
     * @return ListPageBlobRangesDiffResult
     *
     * @see https://docs.microsoft.com/en-us/rest/api/storageservices/version-2015-07-08
     */
    public function listPageBlobRangesDiff(
        $container,
        $blob,
        $previousSnapshotTime,
        ?BlobModels\ListPageBlobRangesOptions $options = null,
    ): ListPageBlobRangesDiffResult;

    /**
     * Creates promise to return a list of page ranges that have been updated
     * or cleared.
     *
     * Creates promise to return a list of page ranges that have been updated
     * or cleared since the snapshot specified by `previousSnapshotTime`. Gets
     * all of the page ranges by default, or only the page ranges over a specific
     * range of bytes if `rangeStart` and `rangeEnd` in the `options` are specified.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param string $previousSnapshotTime previous snapshot time
     *                                                                   for comparison which
     *                                                                   should be prior to the
     *                                                                   snapshot time defined
     *                                                                   in `options`
     * @param ListPageBlobRangesOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/ee691973.aspx
     */
    public function listPageBlobRangesDiffAsync(
        $container,
        $blob,
        $previousSnapshotTime,
        ?BlobModels\ListPageBlobRangesOptions $options = null,
    ): PromiseInterface;

    /**
     * Sets blob tier on the blob.
     *
     * @param string $container name
     * @param string $blob name of the blob
     * @param SetBlobTierOptions|null $options optional parameters
     *
     * @see https://docs.microsoft.com/en-us/rest/api/storageservices/set-blob-tier
     */
    public function setBlobTier(
        $container,
        $blob,
        ?BlobModels\SetBlobTierOptions $options = null,
    );

    /**
     * Sets blob tier on the blob.
     *
     * @param string $container name
     * @param string $blob name of the blob
     * @param SetBlobTierOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see https://docs.microsoft.com/en-us/rest/api/storageservices/set-blob-tier
     */
    public function setBlobTierAsync(
        $container,
        $blob,
        ?BlobModels\SetBlobTierOptions $options = null,
    ): PromiseInterface;

    /**
     * Sets system properties defined for a blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param SetBlobPropertiesOptions|null $options optional parameters
     *
     * @return SetBlobPropertiesResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/ee691966.aspx
     */
    public function setBlobProperties(
        $container,
        $blob,
        ?BlobModels\SetBlobPropertiesOptions $options = null,
    ): SetBlobPropertiesResult;

    /**
     * Creates promise to set system properties defined for a blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param SetBlobPropertiesOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/ee691966.aspx
     */
    public function setBlobPropertiesAsync(
        $container,
        $blob,
        ?BlobModels\SetBlobPropertiesOptions $options = null,
    ): PromiseInterface;

    /**
     * Sets metadata headers on the blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param array $metadata key/value pair representation
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @return SetBlobMetadataResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179414.aspx
     */
    public function setBlobMetadata(
        $container,
        $blob,
        array $metadata,
        ?BlobModels\BlobServiceOptions $options = null,
    ): SetBlobMetadataResult;

    /**
     * Creates promise to set metadata headers on the blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param array $metadata key/value pair representation
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179414.aspx
     */
    public function setBlobMetadataAsync(
        $container,
        $blob,
        array $metadata,
        ?BlobModels\BlobServiceOptions $options = null,
    ): PromiseInterface;

    /**
     * Downloads a blob to a file, the result contains its metadata and
     * properties. The result will not contain a stream pointing to the
     * content of the file.
     *
     * @param string $path The path and name of the file
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param GetBlobOptions|null $options optional parameters
     *
     * @return GetBlobResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179440.aspx
     */
    public function saveBlobToFile(
        $path,
        $container,
        $blob,
        ?BlobModels\GetBlobOptions $options = null,
    ): GetBlobResult;

    /**
     * Creates promise to download a blob to a file, the result contains its
     * metadata and properties. The result will not contain a stream pointing
     * to the content of the file.
     *
     * @param string $path The path and name of the file
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param GetBlobOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @throws \Exception
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179440.aspx
     */
    public function saveBlobToFileAsync(
        $path,
        $container,
        $blob,
        ?BlobModels\GetBlobOptions $options = null,
    ): PromiseInterface;

    /**
     * Undeletes a blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param UndeleteBlobOptions|null $options optional parameters
     *
     * @see https://docs.microsoft.com/en-us/rest/api/storageservices/undelete-blob
     */
    public function undeleteBlob(
        $container,
        $blob,
        ?BlobModels\UndeleteBlobOptions $options = null,
    );

    /**
     * Undeletes a blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param UndeleteBlobOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see https://docs.microsoft.com/en-us/rest/api/storageservices/undelete-blob
     */
    public function undeleteBlobAsync(
        $container,
        $blob,
        ?BlobModels\UndeleteBlobOptions $options = null,
    ): PromiseInterface;

    /**
     * Reads or downloads a blob from the system, including its metadata and
     * properties.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param GetBlobOptions|null $options optional parameters
     *
     * @return GetBlobResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179440.aspx
     */
    public function getBlob(
        $container,
        $blob,
        ?BlobModels\GetBlobOptions $options = null,
    ): GetBlobResult;

    /**
     * Creates promise to read or download a blob from the system, including its
     * metadata and properties.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param GetBlobOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179440.aspx
     */
    public function getBlobAsync(
        $container,
        $blob,
        ?BlobModels\GetBlobOptions $options = null,
    ): PromiseInterface;

    /**
     * Deletes a blob or blob snapshot.
     *
     * Note that if the snapshot entry is specified in the $options then only this
     * blob snapshot is deleted. To delete all blob snapshots, do not set Snapshot
     * and just set getDeleteSnaphotsOnly to true.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param DeleteBlobOptions|null $options optional parameters
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179413.aspx
     */
    public function deleteBlob(
        $container,
        $blob,
        ?BlobModels\DeleteBlobOptions $options = null,
    );

    /**
     * Creates promise to delete a blob or blob snapshot.
     *
     * Note that if the snapshot entry is specified in the $options then only this
     * blob snapshot is deleted. To delete all blob snapshots, do not set Snapshot
     * and just set getDeleteSnaphotsOnly to true.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param DeleteBlobOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd179413.aspx
     */
    public function deleteBlobAsync(
        $container,
        $blob,
        ?BlobModels\DeleteBlobOptions $options = null,
    ): PromiseInterface;

    /**
     * Creates a snapshot of a blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param CreateBlobSnapshotOptions|null $options optional parameters
     *
     * @return CreateBlobSnapshotResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/ee691971.aspx
     */
    public function createBlobSnapshot(
        $container,
        $blob,
        ?BlobModels\CreateBlobSnapshotOptions $options = null,
    ): CreateBlobSnapshotResult;

    /**
     * Creates promise to create a snapshot of a blob.
     *
     * @param string $container The name of the
     *                                                        container.
     * @param string $blob The name of the
     *                                                        blob.
     * @param CreateBlobSnapshotOptions|null $options The optional
     *                                                        parameters.
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/ee691971.aspx
     */
    public function createBlobSnapshotAsync(
        $container,
        $blob,
        ?BlobModels\CreateBlobSnapshotOptions $options = null,
    ): PromiseInterface;

    /**
     * Copies a source blob to a destination blob within the same storage account.
     *
     * @param string $destinationContainer name of container
     * @param string $destinationBlob name of blob
     * @param string $sourceContainer name of container
     * @param string $sourceBlob name of blob
     * @param CopyBlobOptions|null $options optional parameters
     *
     * @return CopyBlobResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd894037.aspx
     */
    public function copyBlob(
        $destinationContainer,
        $destinationBlob,
        $sourceContainer,
        $sourceBlob,
        ?BlobModels\CopyBlobOptions $options = null,
    ): CopyBlobResult;

    /**
     * Creates promise to copy a source blob to a destination blob within the
     * same storage account.
     *
     * @param string $destinationContainer name of the
     *                                                         destination
     *                                                         container
     * @param string $destinationBlob name of the
     *                                                         destination blob
     * @param string $sourceContainer name of the source
     *                                                         container
     * @param string $sourceBlob name of the source
     *                                                         blob
     * @param CopyBlobOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd894037.aspx
     */
    public function copyBlobAsync(
        $destinationContainer,
        $destinationBlob,
        $sourceContainer,
        $sourceBlob,
        ?BlobModels\CopyBlobOptions $options = null,
    ): PromiseInterface;

    /**
     * Copies from a source URL to a destination blob.
     *
     * @param string $destinationContainer name of the
     *                                                                destination
     *                                                                container
     * @param string $destinationBlob name of the
     *                                                                destination
     *                                                                blob
     * @param string $sourceURL URL of the
     *                                                                source
     *                                                                resource
     * @param CopyBlobFromURLOptions|null $options optional
     *                                                                parameters
     *
     * @return CopyBlobResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd894037.aspx
     */
    public function copyBlobFromURL(
        $destinationContainer,
        $destinationBlob,
        $sourceURL,
        ?BlobModels\CopyBlobFromURLOptions $options = null,
    ): CopyBlobResult;

    /**
     * Creates promise to copy from source URL to a destination blob.
     *
     * @param string $destinationContainer name of the
     *                                                                destination
     *                                                                container
     * @param string $destinationBlob name of the
     *                                                                destination
     *                                                                blob
     * @param string $sourceURL URL of the
     *                                                                source
     *                                                                resource
     * @param CopyBlobFromURLOptions|null $options optional
     *                                                                parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/dd894037.aspx
     */
    public function copyBlobFromURLAsync(
        $destinationContainer,
        $destinationBlob,
        $sourceURL,
        ?BlobModels\CopyBlobFromURLOptions $options = null,
    ): PromiseInterface;

    /**
     * Abort a blob copy operation
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param string $copyId copy operation identifier.
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @see https://docs.microsoft.com/en-us/rest/api/storageservices/fileservices/abort-copy-blob
     */
    public function abortCopy(
        $container,
        $blob,
        $copyId,
        ?BlobModels\BlobServiceOptions $options = null,
    );

    /**
     * Creates promise to abort a blob copy operation
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param string $copyId copy operation identifier.
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see https://docs.microsoft.com/en-us/rest/api/storageservices/fileservices/abort-copy-blob
     */
    public function abortCopyAsync(
        $container,
        $blob,
        $copyId,
        ?BlobModels\BlobServiceOptions $options = null,
    ): PromiseInterface;

    /**
     * Establishes an exclusive write lock on a blob. To write to a locked
     * blob, a client must provide a lease ID.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param null $proposedLeaseId lease id when acquiring
     * @param null $leaseDuration the lease duration. A non-infinite
     *                                                       lease can be between 15 and 60 seconds.
     *                                                       Default is never to expire.
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @return LeaseResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/ee691972.aspx
     */
    public function acquireLease(
        $container,
        $blob,
        $proposedLeaseId = null,
        $leaseDuration = null,
        ?BlobModels\BlobServiceOptions $options = null,
    ): LeaseResult;

    /**
     * Creates promise to establish an exclusive one-minute write lock on a blob.
     * To write to a locked blob, a client must provide a lease ID.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param null $proposedLeaseId lease id when acquiring
     * @param null $leaseDuration the lease duration. A non-infinite
     *                                                       lease can be between 15 and 60 seconds.
     *                                                       Default is never to expire.
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/ee691972.aspx
     */
    public function acquireLeaseAsync(
        $container,
        $blob,
        $proposedLeaseId = null,
        $leaseDuration = null,
        ?BlobModels\BlobServiceOptions $options = null,
    ): PromiseInterface;

    /**
     * change an existing lease
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param string $leaseId lease id when acquiring
     * @param string $proposedLeaseId lease id when acquiring
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @return LeaseResult
     *
     * @see https://docs.microsoft.com/en-us/rest/api/storageservices/fileservices/lease-blob
     */
    public function changeLease(
        $container,
        $blob,
        $leaseId,
        $proposedLeaseId,
        ?BlobModels\BlobServiceOptions $options = null,
    ): LeaseResult;

    /**
     * Creates promise to change an existing lease
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param string $leaseId lease id when acquiring
     * @param string $proposedLeaseId the proposed lease id
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see https://docs.microsoft.com/en-us/rest/api/storageservices/fileservices/lease-blob
     */
    public function changeLeaseAsync(
        $container,
        $blob,
        $leaseId,
        $proposedLeaseId,
        ?BlobModels\BlobServiceOptions $options = null,
    ): PromiseInterface;

    /**
     * Renews an existing lease
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param string $leaseId lease id when acquiring
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @return LeaseResult
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/ee691972.aspx
     */
    public function renewLease(
        $container,
        $blob,
        $leaseId,
        ?BlobModels\BlobServiceOptions $options = null,
    ): LeaseResult;

    /**
     * Creates promise to renew an existing lease
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param string $leaseId lease id when acquiring
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/ee691972.aspx
     */
    public function renewLeaseAsync(
        $container,
        $blob,
        $leaseId,
        ?BlobModels\BlobServiceOptions $options = null,
    ): PromiseInterface;

    /**
     * Frees the lease if it is no longer needed so that another client may
     * immediately acquire a lease against the blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param string $leaseId lease id when acquiring
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/ee691972.aspx
     */
    public function releaseLease(
        $container,
        $blob,
        $leaseId,
        ?BlobModels\BlobServiceOptions $options = null,
    );

    /**
     * Creates promise to free the lease if it is no longer needed so that
     * another client may immediately acquire a lease against the blob.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param string $leaseId lease id when acquiring
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/ee691972.aspx
     */
    public function releaseLeaseAsync(
        $container,
        $blob,
        $leaseId,
        ?BlobModels\BlobServiceOptions $options = null,
    ): PromiseInterface;

    /**
     * Ends the lease but ensure that another client cannot acquire a new lease until
     * the current lease period has expired.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param null $breakPeriod
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/ee691972.aspx
     */
    public function breakLease(
        $container,
        $blob,
        $breakPeriod = null,
        ?BlobModels\BlobServiceOptions $options = null,
    );

    /**
     * Creates promise to end the lease but ensure that another client cannot
     * acquire a new lease until the current lease period has expired.
     *
     * @param string $container name of the container
     * @param string $blob name of the blob
     * @param null $breakPeriod
     * @param BlobServiceOptions|null $options optional parameters
     *
     * @return PromiseInterface
     *
     * @see http://msdn.microsoft.com/en-us/library/windowsazure/ee691972.aspx
     */
    public function breakLeaseAsync(
        $container,
        $blob,
        $breakPeriod = null,
        ?BlobModels\BlobServiceOptions $options = null,
    ): PromiseInterface;
}
