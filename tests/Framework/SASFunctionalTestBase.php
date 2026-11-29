<?php

declare(strict_types=1);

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
 * @see      https://github.com/azure/azure-storage-php
 */

namespace AzureOSS\Storage\Tests\Framework;

use AzureOSS\Storage\Blob\BlobRestProxy;
use AzureOSS\Storage\Common\Exceptions\ServiceException;
use AzureOSS\Storage\Common\Internal\Resources;
use AzureOSS\Storage\Common\Internal\StorageServiceSettings;
use PHPUnit\Framework\TestCase;

abstract class SASFunctionalTestBase extends TestCase
{
	protected string $accountName;

	protected string $accountKey;

	private string $blobEndpoint;

	protected BlobRestProxy $blobRestProxy;

	/** @var list<string> */
	private array $createdContainers = [];

	#[\Override]
	protected function setUp(): void
	{
		parent::setUp();
		$connectionString = TestResources::getWindowsAzureStorageServicesConnectionString();
		$settings = StorageServiceSettings::createFromConnectionString($connectionString);
		$accountName = $settings?->getName();
		$accountKey = $settings?->getKey();
		$blobEndpoint = $settings?->getBlobEndpointUri();
		if ($accountName === null || $accountKey === null || $blobEndpoint === null) {
			self::fail('SAS tests require a blob endpoint and shared account key credentials.');
		}

		$this->accountName = $accountName;
		$this->accountKey = $accountKey;
		$this->blobEndpoint = $blobEndpoint;
		$this->blobRestProxy = BlobRestProxy::createBlobService($connectionString);
	}

	#[\Override]
	protected function tearDown(): void
	{
		foreach ($this->createdContainers as $container) {
			try {
				$this->blobRestProxy->deleteContainer($container);
			} catch (ServiceException $exception) {
				if ($exception->getCode() !== TestResources::STATUS_NOT_FOUND) {
					throw $exception;
				}
			}
		}

		parent::tearDown();
	}

	protected function createProxyWithSAS(string $sas): BlobRestProxy
	{
		return BlobRestProxy::createBlobService(sprintf(
			'%s=%s;%s=%s',
			Resources::BLOB_ENDPOINT_NAME,
			$this->blobEndpoint,
			Resources::SAS_TOKEN_NAME,
			$sas,
		));
	}

	protected function createTestContainer(?BlobRestProxy $proxy = null): string
	{
		$container = 'sas-' . bin2hex(random_bytes(12));
		($proxy ?? $this->blobRestProxy)->createContainer($container);
		$this->createdContainers[] = $container;

		return $container;
	}

	protected function sasExpiry(): string
	{
		return gmdate('Y-m-d\TH:i:s\Z', time() + 3600);
	}

	protected function assertBlobContent(BlobRestProxy $proxy, string $container, string $blob, string $content): void
	{
		$stream = $proxy->getBlob($container, $blob)->getContentStream();
		self::assertIsResource($stream);
		try {
			self::assertSame($content, stream_get_contents($stream));
		} finally {
			fclose($stream);
		}
	}

	protected function assertSasForbidden(callable $operation, string ...$errorCodes): void
	{
		try {
			$operation();
		} catch (ServiceException $exception) {
			self::assertSame(TestResources::STATUS_FORBIDDEN, $exception->getCode());
			self::assertContains($exception->getResponse()->getHeaderLine('x-ms-error-code'), $errorCodes);

			return;
		}

		self::fail('The SAS unexpectedly authorized the operation.');
	}
}
