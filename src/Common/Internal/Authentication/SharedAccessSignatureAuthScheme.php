<?php

namespace AzureOSS\Storage\Common\Internal\Authentication;

use AzureOSS\Storage\Common\Internal\Resources;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Uri;

class SharedAccessSignatureAuthScheme implements IAuthScheme
{
	/**
	 * The sas token
	 */
	protected string $sasToken;

	/**
	 * Constructor.
	 *
	 * @param string $sasToken shared access signature token.
	 */
	public function __construct(#[\SensitiveParameter] string $sasToken)
	{
		$this->sasToken = str_starts_with($sasToken, '?') ? substr($sasToken, 1) : $sasToken;
		if ($this->sasToken === '' || str_contains($this->sasToken, '?') || str_contains($this->sasToken, '#')) {
			throw new \InvalidArgumentException(Resources::INVALID_SAS_TOKEN);
		}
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
		$queryValues = [];
		foreach (explode('&', $this->sasToken) as $queryField) {
			$parts = explode('=', $queryField, 2);
			$key = $parts[0];
			$value = $parts[1] ?? null;
			if ($key === '' || $value === null) {
				throw new \InvalidArgumentException(Resources::INVALID_SAS_TOKEN);
			}
			$queryValues[$key] = $value;
		}

		$uri = Uri::withQueryValues($request->getUri(), $queryValues);
		return $request->withUri($uri, true);
	}
}
