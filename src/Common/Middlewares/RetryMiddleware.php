<?php

namespace AzureOSS\Storage\Common\Middlewares;

use AzureOSS\Storage\Common\Internal\Resources;
use AzureOSS\Storage\Common\Internal\Utilities;
use AzureOSS\Storage\Common\LocationMode;
use Closure;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Promise\RejectedPromise;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\UriInterface;

class RetryMiddleware extends MiddlewareBase
{
	private readonly Closure $intervalCalculator;

	private readonly Closure $decider;

	public function __construct(
		callable $intervalCalculator,
		callable $decider,
	) {
		$this->intervalCalculator = $intervalCalculator(...);
		$this->decider = $decider(...);
	}

	/**
	 * This function will be invoked after the request is sent, if
	 * the promise is fulfilled.
	 *
	 * @param RequestInterface $request the request sent.
	 * @param array            $options the options that the request sent with.
	 *
	 * @return callable
	 */
	#[\Override]
	protected function onFulfilled(RequestInterface $request, array $options): callable
	{
		return function (ResponseInterface $response) use ($request, $options) {
			$isSecondary = Utilities::requestSentToSecondary($request, $options);
			$options['retries'] ??= 0;

			if (call_user_func(
				$this->decider,
				$options['retries'],
				$request,
				$response,
				null,
				$isSecondary,
			)) {
				return $this->retry($request, $options);
			}

			//Add the header that indicates the endpoint to be used if
			//continuation token is used for subsequent request.
			return $response->withHeader(
				Resources::X_MS_CONTINUATION_LOCATION_MODE,
				$isSecondary ? LocationMode::SECONDARY_ONLY : LocationMode::PRIMARY_ONLY,
			);
		};
	}

	/**
	 * This function will be executed after the request is sent, if
	 * the promise is rejected.
	 *
	 * @param RequestInterface $request the request sent.
	 * @param array            $options the options that the request sent with.
	 *
	 * @return callable
	 */
	#[\Override]
	protected function onRejected(RequestInterface $request, array $options): callable
	{
		return function ($reason) use ($request, $options) {
			$isSecondary = Utilities::requestSentToSecondary($request, $options);
			$options['retries'] ??= 0;

			if (call_user_func(
				$this->decider,
				$options['retries'],
				$request,
				null,
				$reason,
				$isSecondary,
			)) {
				return $this->retry($request, $options);
			}

			return new RejectedPromise($reason);
		};
	}

	/**
	 * This function does the real retry job.
	 *
	 * @param RequestInterface  $request  the request sent.
	 * @param array             $options  the options that the request sent with.
	 *
	 * @return PromiseInterface
	 */
	private function retry(
		RequestInterface $request,
		array $options,
	): PromiseInterface {
		$options['delay'] = ($this->intervalCalculator)(++$options['retries']);

		$locationMode = $options[Resources::ROS_LOCATION_MODE] ?? LocationMode::PRIMARY_ONLY;
		if (
			$locationMode === LocationMode::PRIMARY_THEN_SECONDARY
			|| $locationMode === LocationMode::SECONDARY_THEN_PRIMARY
		) {
			$request = self::switchEndpoint($request, $options);
		}

		$handler = $options[Resources::ROS_HANDLER];

		return $handler($request, $options);
	}

	private static function switchEndpoint(RequestInterface $request, array $options): RequestInterface
	{
		$primaryUri = $options[Resources::ROS_PRIMARY_URI] ?? null;
		$secondaryUri = $options[Resources::ROS_SECONDARY_URI] ?? null;
		if (!$primaryUri instanceof UriInterface || !$secondaryUri instanceof UriInterface) {
			return $request;
		}

		[$source, $destination] = Utilities::requestSentToSecondary($request, $options)
			? [$secondaryUri, $primaryUri]
			: [$primaryUri, $secondaryUri];
		$uri = $request->getUri();
		if (
			$uri->getScheme() !== $source->getScheme()
			|| $uri->getAuthority() !== $source->getAuthority()
			|| !str_starts_with($uri->getPath(), $source->getPath())
		) {
			return $request;
		}

		$path = $destination->getPath() . substr($uri->getPath(), strlen($source->getPath()));
		$uri = $destination->withPath($path)->withQuery($uri->getQuery());
		return $request->withUri($uri);
	}
}
