<?php

namespace AzureOSS\Storage\Common\Middlewares;

use AzureOSS\Storage\Common\Internal\Resources;
use AzureOSS\Storage\Common\Internal\Validate;
use GuzzleHttp\Exception\RequestException;
use Psr\Http\Client\NetworkExceptionInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

class RetryMiddlewareFactory
{
	//The interval will be increased linearly, the nth retry will have a
	//wait time equal to n * interval.
	public const string LINEAR_INTERVAL_ACCUMULATION = 'Linear';

	//The interval will be increased exponentially, the nth retry will have a
	//wait time equal to pow(2, n) * interval.
	public const string EXPONENTIAL_INTERVAL_ACCUMULATION = 'Exponential';

	//This is for the general type of logic that handles retry.
	public const string GENERAL_RETRY_TYPE = 'General';

	//This is for the append blob retry only.
	public const string APPEND_BLOB_RETRY_TYPE = 'Append Blob Retry';

	/**
	 * Create the retry handler for the Guzzle client, according to the given
	 * attributes.
	 *
	 * @param string $type               The type that controls the logic of
	 *                                   the decider of the retry handler.
	 *                                   Possible value can be
	 *                                   self::GENERAL_RETRY_TYPE or
	 *                                   self::APPEND_BLOB_RETRY_TYPE
	 * @param int    $numberOfRetries    The maximum number of retries.
	 * @param int    $interval           The minimum interval between each retry
	 * @param string $accumulationMethod If the interval increases linearly or
	 *                                   exponentially.
	 *                                   Possible value can be
	 *                                   self::LINEAR_INTERVAL_ACCUMULATION or
	 *                                   self::EXPONENTIAL_INTERVAL_ACCUMULATION
	 * @param bool   $retryConnect       Whether to retry on connection failures.
	 *
	 * @return RetryMiddleware A RetryMiddleware object that contains
	 *                         the logic of how the request should be
	 *                         handled after a response.
	 */
	public static function create(
		$type = self::GENERAL_RETRY_TYPE,
		$numberOfRetries = Resources::DEFAULT_NUMBER_OF_RETRIES,
		$interval = Resources::DEFAULT_RETRY_INTERVAL,
		$accumulationMethod = self::LINEAR_INTERVAL_ACCUMULATION,
		$retryConnect = false,
	): RetryMiddleware {
		//Validate the input parameters
		//type
		Validate::isTrue(
			$type == self::GENERAL_RETRY_TYPE || $type == self::APPEND_BLOB_RETRY_TYPE,
			sprintf(
				Resources::INVALID_PARAM_GENERAL,
				'type',
			),
		);
		//numberOfRetries
		Validate::isTrue(
			$numberOfRetries > 0,
			sprintf(
				Resources::INVALID_NEGATIVE_PARAM,
				'numberOfRetries',
			),
		);
		//interval
		Validate::isTrue(
			$interval > 0,
			sprintf(
				Resources::INVALID_NEGATIVE_PARAM,
				'interval',
			),
		);
		//accumulationMethod
		Validate::isTrue(
			$accumulationMethod == self::LINEAR_INTERVAL_ACCUMULATION
			|| $accumulationMethod == self::EXPONENTIAL_INTERVAL_ACCUMULATION,
			sprintf(
				Resources::INVALID_PARAM_GENERAL,
				'accumulationMethod',
			),
		);
		//retryConnect
		Validate::isBoolean($retryConnect);

		//Get the interval calculator according to the type of the
		//accumulation method.
		$intervalCalculator = $accumulationMethod == self::LINEAR_INTERVAL_ACCUMULATION
			? static::createLinearDelayCalculator($interval)
			: static::createExponentialDelayCalculator($interval);

		//Get the retry decider according to the type of the retry and
		//the number of retries.
		$retryDecider = static::createRetryDecider($type, $numberOfRetries, $retryConnect);

		//construct the retry middle ware.
		return new RetryMiddleware($intervalCalculator, $retryDecider);
	}

	/**
	 * Create the retry decider for the retry handler. It will return a callable
	 * that accepts the number of retries, the request, the response and the
	 * exception, and return the decision for a retry.
	 *
	 * @param string $type         The type of the retry handler.
	 * @param int    $maxRetries   The maximum number of retries to be done.
	 * @param bool   $retryConnect Whether to retry on connection failures.
	 *
	 * @return callable(int, RequestInterface, ResponseInterface|null, mixed, bool): bool
	 */
	protected static function createRetryDecider(string $type, int $maxRetries, bool $retryConnect): callable
	{
		return static function (
			int $retries,
			RequestInterface $request,
			?ResponseInterface $response = null,
			mixed $exception = null,
			bool $isSecondary = false,
		) use ($type, $maxRetries, $retryConnect): bool {
			//Exceeds the retry limit. No retry.
			if ($retries >= $maxRetries) {
				return false;
			}

			if ($response === null) {
				if ($exception instanceof NetworkExceptionInterface) {
					return $retryConnect;
				}

				if (!$exception instanceof RequestException) {
					return false;
				}

				// Guzzle 8 adds a separate exception type for failures with a response.
				$response = method_exists($exception, 'getResponse') ? $exception->getResponse() : null;
				if (!$response instanceof ResponseInterface) {
					return true;
				}
			}

			if ($type == self::GENERAL_RETRY_TYPE) {
				return static::generalRetryDecider(
					$response->getStatusCode(),
					$isSecondary,
				);
			}

			return static::appendBlobRetryDecider(
				$response->getStatusCode(),
				$isSecondary,
			);
		};
	}

	/**
	 * Decide if the given status code indicate the request should be retried.
	 *
	 * @param int  $statusCode  Status code of the previous request.
	 * @param bool $isSecondary Whether the request is sent to secondary endpoint.
	 *
	 * @return bool true if the request should be retried.
	 */
	protected static function generalRetryDecider(int $statusCode, bool $isSecondary): bool
	{
		return (
			$statusCode === 408
			|| ($statusCode >= 500 && !in_array($statusCode, [501, 505], true))
			|| ($isSecondary && $statusCode === 404)
		);
	}

	/**
	 * Decide if the given status code indicate the request should be retried.
	 * This is for append blob.
	 *
	 * @param int  $statusCode  Status code of the previous request.
	 * @param bool $isSecondary Whether the request is sent to secondary endpoint.
	 *
	 * @return bool true if the request should be retried.
	 */
	protected static function appendBlobRetryDecider(int $statusCode, bool $isSecondary): bool
	{
		//The retry logic is different for append blob.
		//First it will need to record the former status code if it is
		//server error. Then if the following request is 412 then it
		//needs to be retried. Currently this is not implemented so will
		//only adapt to the general retry decider.
		//TODO: add logic for append blob's retry when implemented.
		return static::generalRetryDecider($statusCode, $isSecondary);
	}

	/**
	 * Create the delay calculator that increases the interval linearly
	 * according to the number of retries.
	 *
	 * @param int $interval the minimum interval of the retry.
	 *
	 * @return callable(int): (int|float)
	 */
	protected static function createLinearDelayCalculator(int $interval): callable
	{
		return static fn(int $retries): int|float => $retries * $interval;
	}

	/**
	 * Create the delay calculator that increases the interval exponentially
	 * according to the number of retries.
	 *
	 * @param int $interval the minimum interval of the retry.
	 *
	 * @return callable(int): (int|float)
	 */
	protected static function createExponentialDelayCalculator(int $interval): callable
	{
		return static fn(int $retries): int|float => $interval * (2 ** $retries);
	}
}
