<?php

namespace AzureOSS\Storage\Common\Internal;

class Resources
{
    // Connection strings
    public const string USE_DEVELOPMENT_STORAGE_NAME = 'UseDevelopmentStorage';

    public const string DEVELOPMENT_STORAGE_PROXY_URI_NAME = 'DevelopmentStorageProxyUri';

    public const string DEFAULT_ENDPOINTS_PROTOCOL_NAME = 'DefaultEndpointsProtocol';

    public const string ACCOUNT_NAME_NAME = 'AccountName';

    public const string ACCOUNT_KEY_NAME = 'AccountKey';

    public const string SAS_TOKEN_NAME = 'SharedAccessSignature';

    public const string BLOB_ENDPOINT_NAME = 'BlobEndpoint';

    public const string QUEUE_ENDPOINT_NAME = 'QueueEndpoint';

    public const string TABLE_ENDPOINT_NAME = 'TableEndpoint';

    public const string FILE_ENDPOINT_NAME = 'FileEndpoint';

    public const string SHARED_ACCESS_SIGNATURE_NAME = 'SharedAccessSignature';

    public const string ENDPOINT_SUFFIX_NAME = 'EndpointSuffix';

    public const string DEFAULT_ENDPOINT_SUFFIX = 'core.windows.net';

    public const string DEV_STORE_NAME = 'devstoreaccount1';

    public const string DEV_STORE_KEY = 'Eby8vdM02xNOcqFlqUwJPLlmEtlCDXJ1OUzFT50uSRZ6IFsuFq2UVErCz4I6tq/K1SZFPTOtr/KBHBeksoGMGw==';

    public const string BLOB_BASE_DNS_NAME = 'blob.core.windows.net';

    public const string BLOB_DNS_PREFIX = 'blob.';

    public const string QUEUE_BASE_DNS_NAME = 'queue.core.windows.net';

    public const string QUEUE_DNS_PREFIX = 'queue.';

    public const string TABLE_BASE_DNS_NAME = 'table.core.windows.net';

    public const string TABLE_DNS_PREFIX = 'table.';

    public const string FILE_BASE_DNS_NAME = 'file.core.windows.net';

    public const string FILE_DNS_PREFIX = 'file.';

    public const string DEV_STORE_CONNECTION_STRING = 'BlobEndpoint=127.0.0.1:10000;QueueEndpoint=127.0.0.1:10001;TableEndpoint=127.0.0.1:10002;AccountName=devstoreaccount1;AccountKey=Eby8vdM02xNOcqFlqUwJPLlmEtlCDXJ1OUzFT50uSRZ6IFsuFq2UVErCz4I6tq/K1SZFPTOtr/KBHBeksoGMGw==';

    public const string SUBSCRIPTION_ID_NAME = 'SubscriptionID';

    public const string CERTIFICATE_PATH_NAME = 'CertificatePath';

    public const string SECONDARY_STRING = '-secondary';

    public const string PRIMARY_STRING = '-primary';

    // Messages
    public const string INVALID_FUNCTION_NAME = 'The class %s does not have a function named %s.';

    public const string INVALID_TYPE_MSG = 'The provided variable should be of type: ';

    public const string INVALID_META_MSG = 'Metadata cannot contain newline characters.';

    public const string AZURE_ERROR_MSG = "Fail:\nCode: %s\nValue: %s\ndetails (if any): %s.";

    public const string NOT_IMPLEMENTED_MSG = 'This method is not implemented.';

    public const string NULL_OR_EMPTY_MSG = "'%s' can't be NULL or empty.";

    public const string NULL_MSG = "'%s' can't be NULL.";

    public const string INVALID_URL_MSG = 'Provided URL is invalid.';

    public const string INVALID_HT_MSG = 'The header type provided is invalid.';

    public const string INVALID_VERSION_MSG = 'Server does not support any known protocol versions.';

    public const string INVALID_EXC_OBJ_MSG = 'Exception object type should be ServiceException.';

    public const string INVALID_PARAM_MSG = "The provided variable '%s' should be of type '%s'";

    public const string INVALID_VALUE_MSG = "The provided variable '%s' has unexpected value. Reason: '%s'";

    public const string INVALID_STRING_LENGTH = "The provided variable '%s' should be of %s characters long";

    public const string INVALID_SVC_PROP_MSG = 'The provided service properties is invalid.';

    public const string UNKNOWN_SRILZER_MSG = 'The provided serializer type is unknown';

    public const string INVALID_CREATE_SERVICE_OPTIONS_MSG = 'Must provide valid location or affinity group.';

    public const string INVALID_UPDATE_SERVICE_OPTIONS_MSG = 'Must provide either description or label.';

    public const string INVALID_CONFIG_MSG = 'Config object must be of type Configuration';

    public const string INVALID_CONFIG_HOSTNAME = "The provided hostname '%s' is invalid.";

    public const string INVALID_CONFIG_URI = "The provided URI '%s' is invalid. It has to pass the check 'filter_var(<user_uri>, FILTER_VALIDATE_URL)'.";

    public const string INVALID_CONFIG_VALUE = "The provided config value '%s' does not belong to the valid values subset:\n%s";

    public const string INVALID_ACCOUNT_KEY_FORMAT = "The provided account key '%s' is not a valid base64 string. It has to pass the check 'base64_decode(<user_account_key>, true)'.";

    public const string MISSING_CONNECTION_STRING_SETTINGS = "The provided connection string '%s' does not have complete configuration settings.";

    public const string INVALID_CONNECTION_STRING_SETTING_KEY = "The setting key '%s' is not found in the expected configuration setting keys:\n%s";

    public const string INVALID_CERTIFICATE_PATH = "The provided certificate path '%s' is invalid.";

    public const string INSTANCE_TYPE_VALIDATION_MSG = 'The type of %s is %s but is expected to be %s.';

    public const string INVALID_MESSAGE_OBJECT_TO_SERIALIZE = 'The given object does not have required methods, so it could not be serialized.';

    public const string MISSING_CONNECTION_STRING_CHAR = 'Missing %s character';

    public const string ERROR_PARSING_STRING = "'%s' at position %d.";

    public const string INVALID_CONNECTION_STRING = "Argument '%s' is not a valid connection string: '%s'";

    public const string ERROR_CONNECTION_STRING_MISSING_KEY = 'Missing key name';

    public const string ERROR_CONNECTION_STRING_EMPTY_KEY = 'Empty key name';

    public const string ERROR_CONNECTION_STRING_MISSING_CHARACTER = 'Missing %s character';

    public const string ERROR_EMPTY_SETTINGS = 'No keys were found in the connection string';

    public const string MISSING_LOCK_LOCATION_MSG = 'The lock location of the brokered message is missing.';

    public const string INVALID_SAS_TOKEN = "The shared access signatures (SAS) provided is not valid '%s'";

    public const string INVALID_SLOT = "The provided deployment slot '%s' is not valid. Only 'staging' and 'production' are accepted.";

    public const string INVALID_DEPLOYMENT_LOCATOR_MSG = 'A slot or deployment name must be provided.';

    public const string INVALID_CHANGE_MODE_MSG = "The change mode must be 'Auto' or 'Manual'. Use Mode class constants for that purpose.";

    public const string INVALID_DEPLOYMENT_STATUS_MSG = "The change mode must be 'Running' or 'Suspended'. Use DeploymentStatus class constants for that purpose.";

    public const string ERROR_OAUTH_GET_ACCESS_TOKEN = "Unable to get oauth access token for endpoint '%s', account name '%s'";

    public const string ERROR_OAUTH_SERVICE_MISSING = "OAuth service missing for account name '%s'";

    public const string ERROR_METHOD_NOT_FOUND = "Method '%s' not found in object class '%s'";

    public const string ERROR_INVALID_DATE_STRING = "Parameter '%s' is not a date formatted string '%s'";

    public const string ERROR_FILE_COULD_NOT_BE_OPENED = 'Error: file with given path could not be opened or created.';

    public const string INVALID_PARAM_GENERAL = "The provided parameter '%s' is invalid";

    public const string INVALID_NEGATIVE_PARAM = "The provided parameter '%s' should be positive number.";

    public const string SIGNED_SERVICE_INVALID_VALIDATION_MSG = 'The signed service should only be a combination of the letters b(lob) q(ueue) t(able) or f(ile).';

    public const string SIGNED_RESOURCE_TYPE_INVALID_VALIDATION_MSG = 'The signed resource type should only be a combination of the letters s(ervice) c(container) or o(bject).';

    public const string STRING_NOT_WITH_GIVEN_COMBINATION = 'The string should only be a combination of the letters %s.';

    public const string SIGNED_PROTOCOL_INVALID_VALIDATION_MSG = 'The signed protocol is invalid: possible values are https or https,http.';

    public const string ERROR_RESOURCE_TYPE_NOT_SUPPORTED = 'The given resource type cannot be recognized or is not supported.';

    public const string ERROR_TOO_MANY_SIGNED_IDENTIFIERS = 'There can be at most 5 signed identifiers at the same time.';

    public const string INVALID_PERMISSION_PROVIDED = "Invalid permission provided, the permission of resource type '%s' can only be of '%s'";

    public const string INVALID_RESOURCE_TYPE = 'Provided resource type is invalid.';

    public const string ERROR_KEY_NOT_EXIST = "The key '%s' does not exist in the given array.";

    public const string RESOURCE_RANGE_LENGTH_MUST_SET = 'The start and end/length of the range must be set.';

    public const string INVALID_ACCEPT_CONTENT_TYPE = 'The given accept content type is not valid.';

    public const string ERROR_CANNOT_PARSE_XML = 'Cannot parse XML, reasons: %s';

    public const string INVALID_SCHEME = "HTTP scheme can only be string 'http' or 'https'.";

    public const string AAD_TOKEN_MUST_START_WITH_BEARER = "AAD token is invalid, please make sure that it has format 'Bearer ################'";

    // HTTP Headers
    public const string X_MS_HEADER_PREFIX = 'x-ms-';

    public const string X_MS_META_HEADER_PREFIX = 'x-ms-meta-';

    public const string X_MS_VERSION = 'x-ms-version';

    public const string X_MS_DATE = 'x-ms-date';

    public const string X_MS_COPY_ACTION = 'x-ms-copy-action';

    public const string X_MS_COPY_ID = 'x-ms-copy-id';

    public const string X_MS_COPY_COMPLETION_TIME = 'x-ms-copy-completion-time';

    public const string X_MS_COPY_STATUS = 'x-ms-copy-status';

    public const string X_MS_COPY_STATUS_DESCRIPTION = 'x-ms-copy-status-description';

    public const string X_MS_COPY_SOURCE = 'x-ms-copy-source';

    public const string X_MS_COPY_PROGRESS = 'x-ms-copy-progress';

    public const string X_MS_RANGE = 'x-ms-range';

    public const string X_MS_RANGE_GET_CONTENT_MD5 = 'x-ms-range-get-content-md5';

    public const string X_MS_DELETE_SNAPSHOTS = 'x-ms-delete-snapshots';

    public const string X_MS_SNAPSHOT = 'x-ms-snapshot';

    public const string X_MS_SOURCE_IF_MODIFIED_SINCE = 'x-ms-source-if-modified-since';

    public const string X_MS_SOURCE_IF_UNMODIFIED_SINCE = 'x-ms-source-if-unmodified-since';

    public const string X_MS_SOURCE_IF_MATCH = 'x-ms-source-if-match';

    public const string X_MS_SOURCE_IF_NONE_MATCH = 'x-ms-source-if-none-match';

    public const string X_MS_SOURCE_LEASE_ID = 'x-ms-source-lease-id';

    public const string X_MS_CONTINUATION_NEXTTABLENAME = 'x-ms-continuation-nexttablename';

    public const string X_MS_CONTINUATION_NEXTPARTITIONKEY = 'x-ms-continuation-nextpartitionkey';

    public const string X_MS_CONTINUATION_NEXTROWKEY = 'x-ms-continuation-nextrowkey';

    public const string X_MS_REQUEST_ID = 'x-ms-request-id';

    public const string X_MS_CLIENT_REQUEST_ID = 'x-ms-client-request-id';

    public const string X_MS_CONTINUATION_LOCATION_MODE = 'x-ms-continuation-location-mode';

    public const string X_MS_TYPE = 'x-ms-type';

    public const string X_MS_CONTENT_LENGTH = 'x-ms-content-length';

    public const string X_MS_CACHE_CONTROL = 'x-ms-cache-control';

    public const string X_MS_CONTENT_TYPE = 'x-ms-content-type';

    public const string X_MS_CONTENT_MD5 = 'x-ms-content-md5';

    public const string X_MS_CONTENT_ENCODING = 'x-ms-content-encoding';

    public const string X_MS_CONTENT_LANGUAGE = 'x-ms-content-language';

    public const string X_MS_CONTENT_DISPOSITION = 'x-ms-content-disposition';

    public const string X_MS_WRITE = 'x-ms-write';

    public const string ETAG = 'etag';

    public const string LAST_MODIFIED = 'last-modified';

    public const string DATE = 'date';

    public const string AUTHENTICATION = 'authorization';

    public const string WRAP_AUTHORIZATION = 'WRAP access_token="%s"';

    public const string CONTENT_ENCODING = 'content-encoding';

    public const string CONTENT_LANGUAGE = 'content-language';

    public const string CONTENT_LENGTH = 'content-length';

    public const string CONTENT_LENGTH_NO_SPACE = 'contentlength';

    public const string CONTENT_MD5 = 'content-md5';

    public const string CONTENT_TYPE_LOWER_CASE = 'content-type';

    public const string CONTENT_TYPE = 'Content-Type';

    public const string CONTENT_ID = 'content-id';

    public const string CONTENT_RANGE = 'content-range';

    public const string CACHE_CONTROL = 'cache-control';

    public const string CONTENT_DISPOSITION = 'content-disposition';

    public const string IF_MODIFIED_SINCE = 'if-modified-since';

    public const string IF_MATCH = 'if-match';

    public const string IF_NONE_MATCH = 'if-none-match';

    public const string IF_UNMODIFIED_SINCE = 'if-unmodified-since';

    public const string RANGE = 'range';

    public const string DATA_SERVICE_VERSION = 'dataserviceversion';

    public const string MAX_DATA_SERVICE_VERSION = 'maxdataserviceversion';

    public const string ACCEPT_HEADER = 'accept';

    public const string ACCEPT_CHARSET = 'accept-charset';

    public const string USER_AGENT = 'User-Agent';

    public const string PREFER = 'Prefer';

    // HTTP Methods
    public const string HTTP_GET = 'GET';

    public const string HTTP_PUT = 'PUT';

    public const string HTTP_POST = 'POST';

    public const string HTTP_HEAD = 'HEAD';

    public const string HTTP_DELETE = 'DELETE';

    public const string HTTP_MERGE = 'MERGE';

    // Misc
    public const string EMPTY_STRING = '';

    public const string SEPARATOR = ',';

    public const string AZURE_DATE_FORMAT = 'D, d M Y H:i:s T';

    public const string TIMESTAMP_FORMAT = 'Y-m-d H:i:s';

    public const string EMULATED = 'EMULATED';

    public const string EMULATOR_BLOB_URI = '127.0.0.1:10000';

    public const string EMULATOR_QUEUE_URI = '127.0.0.1:10001';

    public const string EMULATOR_TABLE_URI = '127.0.0.1:10002';

    public const string ASTERISK = '*';

    public const string SERVICE_MANAGEMENT_URL = 'https://management.core.windows.net';

    public const string HTTP_SCHEME = 'http';

    public const string HTTPS_SCHEME = 'https';

    public const string SETTING_NAME = 'SettingName';

    public const string SETTING_CONSTRAINT = 'SettingConstraint';

    public const string DEV_STORE_URI = 'http://127.0.0.1';

    public const string SERVICE_URI_FORMAT = '%s://%s.%s';

    public const string WRAP_ENDPOINT_URI_FORMAT = 'https://%s-sb.accesscontrol.windows.net/WRAPv0.9';

    public const int MB_IN_BYTES_1 = 1048576;

    public const int MB_IN_BYTES_4 = 4194304;

    public const int MB_IN_BYTES_32 = 33554432;

    public const int MB_IN_BYTES_64 = 67108864;

    public const int MB_IN_BYTES_128 = 134217728;

    public const int MB_IN_BYTES_256 = 268435456;

    public const int MB_IN_BYTES_100 = 104857600;

    public const int GB_IN_BYTES = 1073741824;

    public const int GB_IN_BYTES_200 = 214748364800;

    public const int MAX_BLOB_BLOCKS = 50000;

    public const int MAX_BLOCK_BLOB_SIZE = 5242880000000;

    public const string RETURN_CONTENT = 'return-content';

    public const int NUMBER_OF_CONCURRENCY = 25;
     //Guzzle's default value
    public const int DEFAULT_NUMBER_OF_RETRIES = 3;

    public const int DEFAULT_RETRY_INTERVAL = 1000;
     //Milliseconds
    public const string BEARER = 'Bearer ';

    // Header values
    public const string COMMON_SDK_VERSION = '1.5.2';

    public const int INT32_MAX = 2147483647;

    public const int INT32_MIN = -2147483648;

    // Query parameter names
    public const string QP_ENTRIES = 'Entries';

    public const string QP_PREFIX = 'Prefix';

    public const string QP_PREFIX_LOWERCASE = 'prefix';

    public const string QP_MAX_RESULTS = 'MaxResults';

    public const string QP_MAX_RESULTS_LOWERCASE = 'maxresults';

    public const string QP_MARKER = 'Marker';

    public const string QP_MARKER_LOWERCASE = 'marker';

    public const string QP_METADATA = 'Metadata';

    public const string QP_NEXT_MARKER = 'NextMarker';

    public const string QP_COMP = 'comp';

    public const string QP_INCLUDE = 'include';

    public const string QP_TIMEOUT = 'timeout';

    public const string QP_REST_TYPE = 'restype';

    public const string QP_SNAPSHOT = 'snapshot';

    public const string QP_COPY_ID = 'copyid';

    public const string QP_NAME = 'Name';

    public const string QP_PROPERTIES = 'Properties';

    public const string QP_LAST_MODIFIED = 'Last-Modified';

    public const string QP_ETAG = 'Etag';

    public const string QP_QUOTA = 'Quota';

    public const string QP_CONTENT_LENGTH = 'Content-Length';

    // Request body content types
    public const string URL_ENCODED_CONTENT_TYPE = 'application/x-www-form-urlencoded';

    public const string BINARY_FILE_TYPE = 'application/octet-stream';

    public const string HTTP_TYPE = 'application/http';

    public const string MULTIPART_MIXED_TYPE = 'multipart/mixed';

    // Common used XML tags
    public const string XTAG_ATTRIBUTES = '@attributes';

    public const string XTAG_NAMESPACE = '@namespace';

    public const string XTAG_LABEL = 'Label';

    public const string XTAG_NAME = 'Name';

    public const string XTAG_DESCRIPTION = 'Description';

    public const string XTAG_LOCATION = 'Location';

    public const string XTAG_AFFINITY_GROUP = 'AffinityGroup';

    public const string XTAG_HOSTED_SERVICES = 'HostedServices';

    public const string XTAG_STORAGE_SERVICES = 'StorageServices';

    public const string XTAG_STORAGE_SERVICE = 'StorageService';

    public const string XTAG_DISPLAY_NAME = 'DisplayName';

    public const string XTAG_SERVICE_NAME = 'ServiceName';

    public const string XTAG_URL = 'Url';

    public const string XTAG_ID = 'ID';

    public const string XTAG_STATUS = 'Status';

    public const string XTAG_HTTP_STATUS_CODE = 'HttpStatusCode';

    public const string XTAG_CODE = 'Code';

    public const string XTAG_MESSAGE = 'Message';

    public const string XTAG_STORAGE_SERVICE_PROPERTIES = 'StorageServiceProperties';

    public const string XTAG_SERVICE_ENDPOINT = 'ServiceEndpoint';

    public const string XTAG_ENDPOINT = 'Endpoint';

    public const string XTAG_ENDPOINTS = 'Endpoints';

    public const string XTAG_PRIMARY = 'Primary';

    public const string XTAG_SECONDARY = 'Secondary';

    public const string XTAG_KEY_TYPE = 'KeyType';

    public const string XTAG_STORAGE_SERVICE_KEYS = 'StorageServiceKeys';

    public const string XTAG_ERROR = 'Error';

    public const string XTAG_HOSTED_SERVICE = 'HostedService';

    public const string XTAG_HOSTED_SERVICE_PROPERTIES = 'HostedServiceProperties';

    public const string XTAG_CREATE_HOSTED_SERVICE = 'CreateHostedService';

    public const string XTAG_CREATE_STORAGE_SERVICE_INPUT = 'CreateStorageServiceInput';

    public const string XTAG_UPDATE_STORAGE_SERVICE_INPUT = 'UpdateStorageServiceInput';

    public const string XTAG_CREATE_AFFINITY_GROUP = 'CreateAffinityGroup';

    public const string XTAG_UPDATE_AFFINITY_GROUP = 'UpdateAffinityGroup';

    public const string XTAG_UPDATE_HOSTED_SERVICE = 'UpdateHostedService';

    public const string XTAG_PACKAGE_URL = 'PackageUrl';

    public const string XTAG_CONFIGURATION = 'Configuration';

    public const string XTAG_START_DEPLOYMENT = 'StartDeployment';

    public const string XTAG_TREAT_WARNINGS_AS_ERROR = 'TreatWarningsAsError';

    public const string XTAG_CREATE_DEPLOYMENT = 'CreateDeployment';

    public const string XTAG_DEPLOYMENT_SLOT = 'DeploymentSlot';

    public const string XTAG_PRIVATE_ID = 'PrivateID';

    public const string XTAG_ROLE_INSTANCE_LIST = 'RoleInstanceList';

    public const string XTAG_UPGRADE_DOMAIN_COUNT = 'UpgradeDomainCount';

    public const string XTAG_ROLE_LIST = 'RoleList';

    public const string XTAG_SDK_VERSION = 'SdkVersion';

    public const string XTAG_INPUT_ENDPOINT_LIST = 'InputEndpointList';

    public const string XTAG_LOCKED = 'Locked';

    public const string XTAG_ROLLBACK_ALLOWED = 'RollbackAllowed';

    public const string XTAG_UPGRADE_STATUS = 'UpgradeStatus';

    public const string XTAG_UPGRADE_TYPE = 'UpgradeType';

    public const string XTAG_CURRENT_UPGRADE_DOMAIN_STATE = 'CurrentUpgradeDomainState';

    public const string XTAG_CURRENT_UPGRADE_DOMAIN = 'CurrentUpgradeDomain';

    public const string XTAG_ROLE_NAME = 'RoleName';

    public const string XTAG_INSTANCE_NAME = 'InstanceName';

    public const string XTAG_INSTANCE_STATUS = 'InstanceStatus';

    public const string XTAG_INSTANCE_UPGRADE_DOMAIN = 'InstanceUpgradeDomain';

    public const string XTAG_INSTANCE_FAULT_DOMAIN = 'InstanceFaultDomain';

    public const string XTAG_INSTANCE_SIZE = 'InstanceSize';

    public const string XTAG_INSTANCE_STATE_DETAILS = 'InstanceStateDetails';

    public const string XTAG_INSTANCE_ERROR_CODE = 'InstanceErrorCode';

    public const string XTAG_OS_VERSION = 'OsVersion';

    public const string XTAG_ROLE_INSTANCE = 'RoleInstance';

    public const string XTAG_ROLE = 'Role';

    public const string XTAG_INPUT_ENDPOINT = 'InputEndpoint';

    public const string XTAG_VIP = 'Vip';

    public const string XTAG_PORT = 'Port';

    public const string XTAG_DEPLOYMENT = 'Deployment';

    public const string XTAG_DEPLOYMENTS = 'Deployments';

    public const string XTAG_REGENERATE_KEYS = 'RegenerateKeys';

    public const string XTAG_SWAP = 'Swap';

    public const string XTAG_PRODUCTION = 'Production';

    public const string XTAG_SOURCE_DEPLOYMENT = 'SourceDeployment';

    public const string XTAG_CHANGE_CONFIGURATION = 'ChangeConfiguration';

    public const string XTAG_MODE = 'Mode';

    public const string XTAG_UPDATE_DEPLOYMENT_STATUS = 'UpdateDeploymentStatus';

    public const string XTAG_ROLE_TO_UPGRADE = 'RoleToUpgrade';

    public const string XTAG_FORCE = 'Force';

    public const string XTAG_UPGRADE_DEPLOYMENT = 'UpgradeDeployment';

    public const string XTAG_UPGRADE_DOMAIN = 'UpgradeDomain';

    public const string XTAG_WALK_UPGRADE_DOMAIN = 'WalkUpgradeDomain';

    public const string XTAG_ROLLBACK_UPDATE_OR_UPGRADE = 'RollbackUpdateOrUpgrade';

    public const string XTAG_CONTAINER_NAME = 'ContainerName';

    public const string XTAG_ACCOUNT_NAME = 'AccountName';

    public const string XTAG_LOGGING = 'Logging';

    public const string XTAG_HOUR_METRICS = 'HourMetrics';

    public const string XTAG_MINUTE_METRICS = 'MinuteMetrics';

    public const string XTAG_CORS = 'Cors';

    public const string XTAG_CORS_RULE = 'CorsRule';

    public const string XTAG_ALLOWED_ORIGINS = 'AllowedOrigins';

    public const string XTAG_ALLOWED_METHODS = 'AllowedMethods';

    public const string XTAG_ALLOWED_HEADERS = 'AllowedHeaders';

    public const string XTAG_EXPOSED_HEADERS = 'ExposedHeaders';

    public const string XTAG_MAX_AGE_IN_SECONDS = 'MaxAgeInSeconds';

    public const string XTAG_SIGNED_IDENTIFIERS = 'SignedIdentifiers';

    public const string XTAG_SIGNED_IDENTIFIER = 'SignedIdentifier';

    public const string XTAG_ACCESS_POLICY = 'AccessPolicy';

    public const string XTAG_SIGNED_START = 'Start';

    public const string XTAG_SIGNED_EXPIRY = 'Expiry';

    public const string XTAG_SIGNED_PERMISSION = 'Permission';

    public const string XTAG_SIGNED_ID = 'Id';

    public const string XTAG_DEFAULT_SERVICE_VERSION = 'DefaultServiceVersion';

    public const string XTAG_GEO_REPLICATION = 'GeoReplication';

    public const string XTAG_LAST_SYNC_TIME = 'LastSyncTime';

    public const string XTAG_PAGE_RANGE = 'PageRange';

    public const string XTAG_CLEAR_RANGE = 'ClearRange';

    public const string XTAG_RANGE_START = 'Start';

    public const string XTAG_RANGE_END = 'End';

    // PHP URL Keys
    public const string PHP_URL_SCHEME = 'scheme';

    public const string PHP_URL_HOST = 'host';

    public const string PHP_URL_PORT = 'port';

    public const string PHP_URL_USER = 'user';

    public const string PHP_URL_PASS = 'pass';

    public const string PHP_URL_PATH = 'path';

    public const string PHP_URL_QUERY = 'query';

    public const string PHP_URL_FRAGMENT = 'fragment';

    // Status Codes
    public const int STATUS_OK = 200;

    public const int STATUS_CREATED = 201;

    public const int STATUS_ACCEPTED = 202;

    public const int STATUS_NO_CONTENT = 204;

    public const int STATUS_PARTIAL_CONTENT = 206;

    public const int STATUS_MOVED_PERMANENTLY = 301;

    // Resource Types
    public const string RESOURCE_TYPE_BLOB = 'b';

    public const string RESOURCE_TYPE_CONTAINER = 'c';

    public const string RESOURCE_TYPE_QUEUE = 'q';

    public const string RESOURCE_TYPE_TABLE = 't';

    public const string RESOURCE_TYPE_SHARE = 's';

    public const string RESOURCE_TYPE_FILE = 'f';

    // Request Options String
    public const string ROS_LOCATION_MODE = 'location_mode';

    public const string ROS_SECONDARY_URI = 'secondary_uri';

    public const string ROS_PRIMARY_URI = 'primary_uri';

    public const string ROS_DECODE_CONTENT = 'decode_content';

    public const string ROS_STREAM = 'stream';

    public const string ROS_HANDLER = 'requestHandler';
}
