<?php

/**
 * LICENSE: The MIT License (the "License")
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 * https://github.com/azure/azure-storage-php/LICENSE
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 *
 * PHP version 5
 *
 * @see      https://github.com/azure/azure-storage-php
 */

namespace AzureOSS\Storage\Tests\Unit\Common\Middlewares;

use AzureOSS\Storage\Blob\BlobRestProxy;
use AzureOSS\Storage\Blob\Models\BlobServiceOptions;
use AzureOSS\Storage\Common\Internal\Resources;
use AzureOSS\Storage\Common\LocationMode;
use AzureOSS\Storage\Common\Middlewares\RetryMiddlewareFactory;
use AzureOSS\Storage\Tests\Framework\ReflectionTestBase;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;

class RetryMiddlewareFactoryTest extends ReflectionTestBase
{
	public function testCreateWithNegativeNumberOfRetries(): void
	{
		$this->expectException(\InvalidArgumentException::class);
		$this->expectExceptionMessage('should be positive number');

		RetryMiddlewareFactory::create(
			RetryMiddlewareFactory::GENERAL_RETRY_TYPE,
			-1,
			Resources::DEFAULT_RETRY_INTERVAL,
			RetryMiddlewareFactory::LINEAR_INTERVAL_ACCUMULATION,
		);
	}

	public function testCreateWithNegativeInterval(): void
	{
		$this->expectException(\InvalidArgumentException::class);
		$this->expectExceptionMessage('should be positive number');

		RetryMiddlewareFactory::create(
			RetryMiddlewareFactory::GENERAL_RETRY_TYPE,
			Resources::DEFAULT_NUMBER_OF_RETRIES,
			-1,
			RetryMiddlewareFactory::LINEAR_INTERVAL_ACCUMULATION,
		);
	}

	public function testCreateWithInvalidType(): void
	{
		$this->expectException(\InvalidArgumentException::class);
		$this->expectExceptionMessage('is invalid');

		RetryMiddlewareFactory::create(
			'string that does not make sense',
			Resources::DEFAULT_NUMBER_OF_RETRIES,
			Resources::DEFAULT_RETRY_INTERVAL,
			RetryMiddlewareFactory::LINEAR_INTERVAL_ACCUMULATION,
		);
	}

	public function testCreateWithInvalidAccumulationMethod(): void
	{
		$this->expectException(\InvalidArgumentException::class);
		$this->expectExceptionMessage('is invalid');

		RetryMiddlewareFactory::create(
			RetryMiddlewareFactory::GENERAL_RETRY_TYPE,
			Resources::DEFAULT_NUMBER_OF_RETRIES,
			Resources::DEFAULT_RETRY_INTERVAL,
			'string that does not make sense',
		);
	}

	public function testCreateRetryDeciderWithGeneralRetryDecider(): void
	{
		$createRetryDecider = self::getMethod('createRetryDecider', new RetryMiddlewareFactory());
		$generalDecider = $createRetryDecider->invokeArgs(
			null,
			[RetryMiddlewareFactory::GENERAL_RETRY_TYPE, 3, false],
		);
		$request = new Request('PUT', '127.0.0.1');
		$retryResult_1 = $generalDecider(1, $request, new Response(408)); //retry
		$retryResult_2 = $generalDecider(1, $request, new Response(501)); //no-retry
		$retryResult_3 = $generalDecider(1, $request, new Response(505)); //no-retry
		$retryResult_4 = $generalDecider(1, $request, new Response(200)); //no-retry
		$retryResult_5 = $generalDecider(1, $request, new Response(503)); //retry
		$retryResult_6 = $generalDecider(4, $request, new Response(503)); //no-retry
		$retryResult_7 = $generalDecider(1, $request, null, new ConnectException('message', $request)); //no-retry
		$retryResult_8 = $generalDecider(1, $request, null, new RequestException('message', $request)); //retry
		$notFound = RequestException::create($request, new Response(404));

		//assert
		self::assertTrue($retryResult_1);
		self::assertFalse($retryResult_2);
		self::assertFalse($retryResult_3);
		self::assertFalse($retryResult_4);
		self::assertTrue($retryResult_5);
		self::assertFalse($retryResult_6);
		self::assertFalse($retryResult_7);
		self::assertTrue($retryResult_8);
		self::assertFalse($generalDecider(1, $request, null, $notFound));
		self::assertTrue($generalDecider(1, $request, null, $notFound, true));
	}

	public function testCreateRetryDeciderWithConnectionRetries(): void
	{
		$createRetryDecider = self::getMethod('createRetryDecider', new RetryMiddlewareFactory());
		$generalDecider = $createRetryDecider->invokeArgs(
			null,
			[RetryMiddlewareFactory::GENERAL_RETRY_TYPE, 3, true],
		);
		$request = new Request('PUT', '127.0.0.1');
		$retryResult = $generalDecider(1, $request, null, new ConnectException('message', $request));
		self::assertTrue($retryResult);
	}

	public function testResendsRequestToSecondaryEndpointAfterTransientFailure(): void
	{
		$mock = new MockHandler([new Response(503), new Response(200)]);
		$proxy = new BlobRestProxy(
			'https://account.blob.core.windows.net/primary',
			'https://account-secondary.blob.core.windows.net/secondary',
			'account',
			['http' => ['handler' => $mock]],
		);
		$proxy->pushMiddleware(RetryMiddlewareFactory::create(numberOfRetries: 1, interval: 1));
		$options = new BlobServiceOptions();
		$options->setLocationMode(LocationMode::PRIMARY_THEN_SECONDARY);

		$proxy->getContainerProperties('example', $options);

		self::assertCount(0, $mock);
		self::assertSame(
			'https://account-secondary.blob.core.windows.net/secondary/example?restype=container',
			(string) $mock->getLastRequest()?->getUri(),
		);
	}

	public function testCreateLinearDelayCalculator(): void
	{
		$creator = self::getMethod('createLinearDelayCalculator', new RetryMiddlewareFactory());
		$linearDelayCalculator = $creator->invokeArgs(null, [1000]);
		for ($index = 0; $index < 10; ++$index) {
			self::assertEquals($index * 1000, $linearDelayCalculator($index));
		}
	}

	public function testCreateExponentialDelayCalculator(): void
	{
		$creator = self::getMethod('createExponentialDelayCalculator', new RetryMiddlewareFactory());
		$exponentialDelayCalculator = $creator->invokeArgs(null, [1000]);
		for ($index = 0; $index < 3; ++$index) {
			$pow = (int) 2 ** $index;
			self::assertEquals($pow * 1000, $exponentialDelayCalculator($index));
		}
	}
}
