<?php

namespace AzureOSS\Storage\Blob\Internal;

use AzureOSS\Storage\Common\Internal\Resources;

class BlobResources extends Resources
{
    public const string BLOB_SDK_VERSION = '1.5.4';

    public const string STORAGE_API_LATEST_VERSION = '2017-11-09';

    // Error messages
    public const string INVALID_BTE_MSG = 'The blob block type must exist in %s';

    public const string INVALID_BLOB_PAT_MSG = 'The provided access type is invalid.';

    public const string INVALID_ACH_MSG = 'The provided access condition header is invalid';

    public const string ERROR_TOO_LARGE_FOR_BLOCK_BLOB = 'Error: Exceeds the upper limit of the blob.';

    public const string ERROR_RANGE_NOT_ALIGN_TO_512 = 'Error: Range of the page blob must be align to 512';

    public const string ERROR_CONTAINER_NOT_EXIST = 'The specified container does not exist';

    public const string ERROR_BLOB_NOT_EXIST = 'The specified blob does not exist';

    public const string CONTENT_SIZE_TOO_LARGE = 'The content is too large for the selected blob type.';

    // Headers
    public const string X_MS_BLOB_PUBLIC_ACCESS = 'x-ms-blob-public-access';

    public const string X_MS_BLOB_SEQUENCE_NUMBER = 'x-ms-blob-sequence-number';

    public const string X_MS_BLOB_SEQUENCE_NUMBER_ACTION = 'x-ms-sequence-number-action';

    public const string X_MS_BLOB_TYPE = 'x-ms-blob-type';

    public const string X_MS_BLOB_CONTENT_TYPE = 'x-ms-blob-content-type';

    public const string X_MS_BLOB_CONTENT_ENCODING = 'x-ms-blob-content-encoding';

    public const string X_MS_BLOB_CONTENT_LANGUAGE = 'x-ms-blob-content-language';

    public const string X_MS_BLOB_CONTENT_MD5 = 'x-ms-blob-content-md5';

    public const string X_MS_BLOB_CACHE_CONTROL = 'x-ms-blob-cache-control';

    public const string X_MS_BLOB_CONTENT_DISPOSITION = 'x-ms-blob-content-disposition';

    public const string X_MS_BLOB_CONTENT_LENGTH = 'x-ms-blob-content-length';

    public const string X_MS_BLOB_CONDITION_MAXSIZE = 'x-ms-blob-condition-maxsize';

    public const string X_MS_BLOB_CONDITION_APPENDPOS = 'x-ms-blob-condition-appendpos';

    public const string X_MS_BLOB_APPEND_OFFSET = 'x-ms-blob-append-offset';

    public const string X_MS_BLOB_COMMITTED_BLOCK_COUNT = 'x-ms-blob-committed-block-count';

    public const string X_MS_LEASE_DURATION = 'x-ms-lease-duration';

    public const string X_MS_LEASE_ID = 'x-ms-lease-id';

    public const string X_MS_LEASE_TIME = 'x-ms-lease-time';

    public const string X_MS_LEASE_STATUS = 'x-ms-lease-status';

    public const string X_MS_LEASE_STATE = 'x-ms-lease-state';

    public const string X_MS_LEASE_ACTION = 'x-ms-lease-action';

    public const string X_MS_PROPOSED_LEASE_ID = 'x-ms-proposed-lease-id';

    public const string X_MS_LEASE_BREAK_PERIOD = 'x-ms-lease-break-period';

    public const string X_MS_PAGE_WRITE = 'x-ms-page-write';

    public const string X_MS_REQUEST_SERVER_ENCRYPTED = 'x-ms-request-server-encrypted';

    public const string X_MS_SERVER_ENCRYPTED = 'x-ms-server-encrypted';

    public const string X_MS_INCREMENTAL_COPY = 'x-ms-incremental-copy';

    public const string X_MS_COPY_DESTINATION_SNAPSHOT = 'x-ms-copy-destination-snapshot';

    public const string X_MS_ACCESS_TIER = 'x-ms-access-tier';

    public const string X_MS_ACCESS_TIER_INFERRED = 'x-ms-access-tier-inferred';

    public const string X_MS_ACCESS_TIER_CHANGE_TIME = 'x-ms-access-tier-change-time';

    public const string X_MS_ARCHIVE_STATUS = 'x-ms-archive-status';

    public const string MAX_BLOB_SIZE = 'x-ms-blob-condition-maxsize';

    public const string MAX_APPEND_POSITION = 'x-ms-blob-condition-appendpos';

    public const string SEQUENCE_NUMBER_LESS_THAN_OR_EQUAL = 'x-ms-if-sequence-number-le';

    public const string SEQUENCE_NUMBER_LESS_THAN = 'x-ms-if-sequence-number-lt';

    public const string SEQUENCE_NUMBER_EQUAL = 'x-ms-if-sequence-number-eq';

    public const string BLOB_CONTENT_MD5 = 'x-ms-blob-content-md5';

    // Query parameters
    public const string QP_DELIMITER = 'Delimiter';

    public const string QP_BLOCKID = 'blockid';

    public const string QP_BLOCK_LIST_TYPE = 'blocklisttype';

    public const string QP_PRE_SNAPSHOT = 'prevsnapshot';

    // Resource permissions
    public const array ACCESS_PERMISSIONS = [
        Resources::RESOURCE_TYPE_BLOB => ['r', 'a', 'c', 'w', 'd'],
        Resources::RESOURCE_TYPE_CONTAINER => ['r', 'a', 'c', 'w', 'd', 'l'],
    ];
}
