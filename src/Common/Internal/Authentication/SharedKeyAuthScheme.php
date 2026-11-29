<?php

namespace AzureOSS\Storage\Common\Internal\Authentication;

use AzureOSS\Storage\Common\Internal\Resources;
use GuzzleHttp\Psr7\Query;
use GuzzleHttp\Psr7\Request;
use Psr\Http\Message\UriInterface;

class SharedKeyAuthScheme implements IAuthScheme
{
	/**
	 * @var list<string>
	 */
	protected array $includedHeaders = [];

	/**
	 * Constructor.
	 *
	 * @param string $accountName storage account name.
	 * @param string $accountKey  storage account primary or secondary key.
	 */
	public function __construct(
		protected string $accountName,
		#[\SensitiveParameter]
		protected string $accountKey,
	) {
		$this->includedHeaders[] = Resources::CONTENT_ENCODING;
		$this->includedHeaders[] = Resources::CONTENT_LANGUAGE;
		$this->includedHeaders[] = Resources::CONTENT_LENGTH;
		$this->includedHeaders[] = Resources::CONTENT_MD5;
		$this->includedHeaders[] = Resources::CONTENT_TYPE;
		$this->includedHeaders[] = Resources::DATE;
		$this->includedHeaders[] = Resources::IF_MODIFIED_SINCE;
		$this->includedHeaders[] = Resources::IF_MATCH;
		$this->includedHeaders[] = Resources::IF_NONE_MATCH;
		$this->includedHeaders[] = Resources::IF_UNMODIFIED_SINCE;
		$this->includedHeaders[] = Resources::RANGE;
	}

	/**
	 * Computes the authorization signature for blob and queue shared key.
	 *
	 * @param array<string, string|int|list<string>> $headers Request headers.
	 * @param string|UriInterface $url request URL.
	 * @param array<array-key, list<string|null>|string|null> $queryParams Decoded query variables.
	 * @param string $httpMethod  request http method.
	 *
	 * @see Blob and Queue Services (Shared Key Authentication) at
	 *      http://msdn.microsoft.com/en-us/library/windowsazure/dd179428.aspx
	 *
	 * @return string
	 */
	protected function computeSignature(
		array $headers,
		string|UriInterface $url,
		array $queryParams,
		string $httpMethod,
	): string {
		$headers = array_map(
			static fn(array|int|string $value): string => is_array($value) ? implode(',', $value) : (string) $value,
			array_change_key_case($headers),
		);
		$canonicalizedHeaders = $this->computeCanonicalizedHeaders($headers);

		if (array_key_exists(Resources::X_MS_DATE, $headers)) {
			unset($headers[strtolower(Resources::DATE)]);
		}
		$lengthHeader = strtolower(Resources::CONTENT_LENGTH);
		if (
			($headers[$lengthHeader] ?? '') === '0'
			&& strcmp($headers[Resources::X_MS_VERSION] ?? '', '2014-02-14') > 0
		) {
			unset($headers[$lengthHeader]);
		}

		return implode("\n", [
			strtoupper($httpMethod),
			...array_map(
				static fn(string $header): string => $headers[strtolower($header)] ?? '',
				$this->includedHeaders,
			),
			...$canonicalizedHeaders,
			$this->computeCanonicalizedResource($url, $queryParams),
		]);
	}

	/**
	 * Returns authorization header to be included in the request.
	 *
	 * @param array<string, string|int|list<string>> $headers Request headers.
	 * @param string|UriInterface $url request URL.
	 * @param array<array-key, list<string|null>|string|null> $queryParams Decoded query variables.
	 * @param string $httpMethod  request http method.
	 *
	 * @see Specifying the Authorization Header section at
	 *      http://msdn.microsoft.com/en-us/library/windowsazure/dd179428.aspx
	 *
	 * @return string
	 */
	public function getAuthorizationHeader(
		array $headers,
		string|UriInterface $url,
		array $queryParams,
		string $httpMethod,
	): string {
		$signature = $this->computeSignature(
			$headers,
			$url,
			$queryParams,
			$httpMethod,
		);

		$key = base64_decode($this->accountKey, true);
		if ($key === false) {
			throw new \InvalidArgumentException('The storage account key must be a valid base64 string.');
		}

		return 'SharedKey ' . $this->accountName . ':' . base64_encode(hash_hmac('sha256', $signature, $key, true));
	}

	/**
	 * Computes canonicalized headers for headers array.
	 *
	 * @param array<string, string|int|list<string>> $headers Request headers.
	 *
	 * @see Constructing the Canonicalized Headers String section at
	 *      http://msdn.microsoft.com/en-us/library/windowsazure/dd179428.aspx
	 *
	 * @return list<string>
	 */
	protected function computeCanonicalizedHeaders(array $headers): array
	{
		$canonicalizedHeaders = [];
		$normalizedHeaders = [];
		$validPrefix = Resources::X_MS_HEADER_PREFIX;

		foreach ($headers as $header => $value) {
			// Convert header to lower case.
			$header = strtolower($header);

			// Retrieve all headers for the resource that begin with x-ms-,
			// including the x-ms-date header.
			if (str_starts_with($header, $validPrefix)) {
				// Unfold the string by replacing any breaking white space
				// (meaning what splits the headers, which is \r\n) with a single
				// space.
				$value = is_array($value) ? implode(',', $value) : (string) $value;
				$value = str_replace("\r\n", ' ', $value);

				// Trim any white space around the colon in the header.
				$value = trim($value);
				$header = rtrim($header);

				$normalizedHeaders[$header] = $value;
			}
		}

		// Sort the headers lexicographically by header name, in ascending order.
		// Note that each header may appear only once in the string.
		ksort($normalizedHeaders);

		foreach ($normalizedHeaders as $key => $value) {
			$canonicalizedHeaders[] = $key . ':' . $value;
		}

		return $canonicalizedHeaders;
	}

	/**
	 * Computes the canonicalized resource using Table Storage format.
	 *
	 * @param array<string, string> $queryParams Decoded query variables.
	 *
	 * @see Constructing the Canonicalized Resource String section at
	 *      http://msdn.microsoft.com/en-us/library/windowsazure/dd179428.aspx
	 *
	 * @return string
	 */
	protected function computeCanonicalizedResourceForTable(string $url, array $queryParams): string
	{
		$queryParams = array_change_key_case($queryParams);

		// 1. Beginning with an empty string (""), append a forward slash (/),
		//    followed by the name of the account that owns the accessed resource.
		$canonicalizedResource = '/' . $this->accountName;

		// 2. Append the resource's encoded URI path, without any query parameters.
		$canonicalizedResource .= (string) parse_url($url, PHP_URL_PATH);

		// 3. The query string should include the question mark and the comp
		//    parameter (for example, ?comp=metadata). No other parameters should
		//    be included on the query string.
		if (array_key_exists(Resources::QP_COMP, $queryParams)) {
			$canonicalizedResource .= '?' . Resources::QP_COMP . '=';
			$canonicalizedResource .= $queryParams[Resources::QP_COMP];
		}

		return $canonicalizedResource;
	}

	/**
	 * Computes canonicalized resources from URL.
	 *
	 * @param array<array-key, list<string|null>|string|null> $queryParams Decoded query variables.
	 *
	 * @see Constructing the Canonicalized Resource String section at
	 *      http://msdn.microsoft.com/en-us/library/windowsazure/dd179428.aspx
	 *
	 * @return string
	 */
	protected function computeCanonicalizedResource(string|UriInterface $url, array $queryParams): string
	{
		$path = $url instanceof UriInterface ? $url->getPath() : parse_url($url, PHP_URL_PATH);
		$canonicalizedResource = '/' . $this->accountName . (is_string($path) && $path !== '' ? $path : '/');

		$normalizedQuery = [];
		foreach ($queryParams as $key => $value) {
			$key = strtolower((string) $key);
			$normalizedQuery[$key] = array_merge(
				$normalizedQuery[$key] ?? [],
				is_array($value) ? $value : [$value],
			);
		}
		ksort($normalizedQuery, SORT_STRING);

		foreach ($normalizedQuery as $key => $values) {
			sort($values, SORT_STRING);
			$canonicalizedResource .= "\n" . $key . ':' . implode(',', $values);
		}

		return $canonicalizedResource;
	}

	/**
	 * Adds authentication header to the request headers.
	 *
	 * @param \GuzzleHttp\Psr7\Request $request HTTP request object.
	 *
	 * @abstract
	 *
	 * @return \GuzzleHttp\Psr7\Request
	 */
	#[\Override]
	public function signRequest(Request $request): Request
	{
		/** @var array<string, list<string>> $requestHeaders */
		$requestHeaders = $request->getHeaders();
		/** @var array<array-key, list<string|null>|string|null> $queryParams */
		$queryParams = Query::parse($request->getUri()->getQuery());

		$signedKey = $this->getAuthorizationHeader(
			$requestHeaders,
			$request->getUri(),
			$queryParams,
			$request->getMethod(),
		);

		return $request->withHeader(Resources::AUTHENTICATION, $signedKey);
	}
}
