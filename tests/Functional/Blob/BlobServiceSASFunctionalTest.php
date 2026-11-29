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

namespace AzureOSS\Storage\Tests\Functional\Blob;

use AzureOSS\Storage\Blob\BlobRestProxy;
use AzureOSS\Storage\Blob\BlobSharedAccessSignatureHelper;
use AzureOSS\Storage\Common\Internal\Resources;
use AzureOSS\Storage\Tests\Framework\SASFunctionalTestBase;
use PHPUnit\Framework\Attributes\DataProvider;

final class BlobServiceSASFunctionalTest extends SASFunctionalTestBase
{
	/** @return iterable<string, array{string}> */
	public static function blobNames(): iterable
	{
		yield 'ASCII' => ['blob'];
		yield 'UTF-8' => ['eñe20!'];
	}

	#[DataProvider('blobNames')]
	public function testContainerSasAllowsBlobLifecycle(string $blobPrefix): void
	{
		$container = $this->createTestContainer();
		$proxy = $this->createBlobServiceSasProxy(Resources::RESOURCE_TYPE_CONTAINER, $container, 'racwdl');

		$appendBlob = $blobPrefix . '-append';
		$content = random_bytes(1024);
		$proxy->createAppendBlob($container, $appendBlob);
		$blobs = $proxy->listBlobs($container)->getBlobs();
		self::assertCount(1, $blobs);
		self::assertSame($appendBlob, $blobs[0]->getName());
		$proxy->appendBlock($container, $appendBlob, $content);

		$blockBlob = $blobPrefix . '-block';
		$proxy->createBlockBlob($container, $blockBlob, $content);
		$this->assertBlobContent($proxy, $container, $appendBlob, $content);
		$this->assertBlobContent($proxy, $container, $blockBlob, $content);

		$proxy->deleteBlob($container, $appendBlob);
		$proxy->deleteBlob($container, $blockBlob);
		self::assertSame([], $proxy->listBlobs($container)->getBlobs());
	}

	public function testContainerSasCannotAccessAnotherContainer(): void
	{
		$signedContainer = $this->createTestContainer();
		$otherContainer = $this->createTestContainer();
		$proxy = $this->createBlobServiceSasProxy(Resources::RESOURCE_TYPE_CONTAINER, $signedContainer, 'racwdl');

		$this->assertSasForbidden(
			static fn() => $proxy->createAppendBlob($otherContainer, 'blob'),
			'AuthenticationFailed',
			'AuthorizationFailure',
		);
		$this->assertSasForbidden(
			static fn() => $proxy->listBlobs($otherContainer),
			'AuthenticationFailed',
			'AuthorizationFailure',
		);
	}

	public function testContainerSasWithoutListPermissionRejectsListing(): void
	{
		$container = $this->createTestContainer();
		$proxy = $this->createBlobServiceSasProxy(Resources::RESOURCE_TYPE_CONTAINER, $container, 'cd');

		$proxy->createAppendBlob($container, 'blob');
		$this->assertSasForbidden(
			static fn() => $proxy->listBlobs($container),
			'AuthorizationPermissionMismatch',
		);
		$proxy->deleteBlob($container, 'blob');
	}

	public function testBlobSasCannotListItsContainer(): void
	{
		$container = $this->createTestContainer();
		$blob = 'eñe20!';
		$proxy = $this->createBlobServiceSasProxy(Resources::RESOURCE_TYPE_BLOB, $container . '/' . $blob, 'racwd');

		$content = random_bytes(20);
		$proxy->createBlockBlob($container, $blob, $content);
		$this->assertBlobContent($proxy, $container, $blob, $content);
		$this->assertSasForbidden(
			static fn() => $proxy->listBlobs($container),
			'AuthorizationResourceTypeMismatch',
			'AuthenticationFailed',
			'AuthorizationFailure',
		);
		$proxy->deleteBlob($container, $blob);
	}

	private function createBlobServiceSasProxy(string $resource, string $name, string $permissions): BlobRestProxy
	{
		$helper = new BlobSharedAccessSignatureHelper($this->accountName, $this->accountKey);

		return $this->createProxyWithSAS($helper->generateBlobServiceSharedAccessSignatureToken(
			$resource,
			$name,
			$permissions,
			$this->sasExpiry(),
		));
	}
}
