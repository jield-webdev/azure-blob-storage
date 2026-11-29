<?php

namespace AzureOSS\Storage\Common\Exceptions;

use AzureOSS\Storage\Common\Internal\Resources;
use Psr\Http\Message\ResponseInterface;

class ServiceException extends \LogicException
{
	private ResponseInterface $response;

	private string $errorText;

	private string $errorMessage;

	/**
	 * Constructor
	 *
	 * @param ResponseInterface $response The response received that causes the
	 *                                    exception.
	 *
	 * @internal
	 */
	public function __construct(ResponseInterface $response)
	{
		parent::__construct(
			sprintf(
				Resources::AZURE_ERROR_MSG,
				$response->getStatusCode(),
				$response->getReasonPhrase(),
				$response->getBody(),
			),
		);
		$this->code = $response->getStatusCode();
		$this->response = $response;
		$this->errorText = $response->getReasonPhrase();
		$this->errorMessage = self::parseErrorMessage($response);
	}

	/**
	 * Error message to be parsed.
	 *
	 * @param ResponseInterface $response The response with a response body.
	 *
	 * @internal
	 *
	 * @return string
	 */
	protected static function parseErrorMessage(ResponseInterface $response): string
	{
		$body = (string) $response->getBody();
		$internalErrors = libxml_use_internal_errors(true);
		try {
			$parsed = new \SimpleXMLElement($body, LIBXML_NONET);
			return isset($parsed->Message) ? (string) $parsed->Message : $body;
		} catch (\Exception) {
			return $body;
		} finally {
			libxml_use_internal_errors($internalErrors);
		}
	}

	/**
	 * Gets error text.
	 *
	 * @return string
	 */
	public function getErrorText(): string
	{
		return $this->errorText;
	}

	/**
	 * Gets detailed error message.
	 *
	 * @return string
	 */
	public function getErrorMessage(): string
	{
		return $this->errorMessage;
	}

	/**
	 * Gets the request ID of the failure.
	 *
	 * @return string
	 */
	public function getRequestID(): string
	{
		$requestID = '';
		if (array_key_exists(
			Resources::X_MS_REQUEST_ID,
			$this->getResponse()->getHeaders(),
		)) {
			$requestID = $this->getResponse()
				->getHeaders()[Resources::X_MS_REQUEST_ID][0];
		}

		return $requestID;
	}

	/**
	 * Gets the Date of the failure.
	 *
	 * @return string
	 */
	public function getDate(): string
	{
		$date = '';
		if (array_key_exists(
			Resources::DATE,
			$this->getResponse()->getHeaders(),
		)) {
			$date = $this->getResponse()
				->getHeaders()[Resources::DATE][0];
		}

		return $date;
	}

	/**
	 * Gets the response of the failue.
	 *
	 * @return ResponseInterface
	 */
	public function getResponse(): ResponseInterface
	{
		return $this->response;
	}
}
