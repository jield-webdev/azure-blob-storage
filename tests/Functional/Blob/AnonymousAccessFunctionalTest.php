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

namespace AzureOSS\Storage\Tests\Functional\Blob;

use AzureOSS\Storage\Blob\BlobRestProxy;
use AzureOSS\Storage\Blob\Models\PublicAccessType;
use AzureOSS\Storage\Common\Exceptions\ServiceException;
use AzureOSS\Storage\Tests\Framework\TestResources;

/**
 * Tests for account SAS proxy tests.
 *
 * @see      https://github.com/azure/azure-storage-php
 */
class AnonymousAccessFunctionalTest extends \PHPUnit\Framework\TestCase
{
	private ?string $containerName = null;
	private static $blobRestProxy;

	#[\Override]
	public static function setUpBeforeClass(): void
	{
		parent::setUpBeforeClass();
		$connectionString = TestResources::getWindowsAzureStorageServicesConnectionString();
		self::$blobRestProxy = BlobRestProxy::createBlobService($connectionString);
	}

	#[\Override]
	protected function setUp(): void
	{
		parent::setUp();
		$name = TestResources::getInterestingName('con');
		self::$blobRestProxy->createContainer($name);
		$this->containerName = $name;
	}

	#[\Override]
	protected function tearDown(): void
	{
		if ($this->containerName !== null) {
			self::$blobRestProxy->deleteContainer($this->containerName);
		}
		parent::tearDown();
	}

	public function testPublicAccessContainerAndBlob()
	{
		$acl = self::$blobRestProxy->getContainerAcl($this->containerName)->getContainerAcl();
		$acl->setPublicAccess(PublicAccessType::CONTAINER_AND_BLOBS);
		self::$blobRestProxy->setContainerAcl($this->containerName, $acl);

		$pEndpoint = (string) self::$blobRestProxy->getPsrPrimaryUri();

		$proxy =
			BlobRestProxy::createContainerAnonymousAccess(
				$pEndpoint,
			);

		$result = $proxy->listBlobs($this->containerName);

		self::assertCount(0, $result->getBlobs());

		$blob = TestResources::getInterestingName('b');
		self::$blobRestProxy->createPageBlob($this->containerName, $blob, 512);
		$result = $proxy->listBlobs($this->containerName);
		self::assertCount(1, $result->getBlobs());
		self::$blobRestProxy->deleteBlob($this->containerName, $blob);
		$result = $proxy->listBlobs($this->containerName);
		self::assertCount(0, $result->getBlobs());
	}

	public function testPublicAccessBlobOnly()
	{
		$acl = self::$blobRestProxy->getContainerAcl($this->containerName)->getContainerAcl();
		$acl->setPublicAccess(PublicAccessType::BLOBS_ONLY);
		self::$blobRestProxy->setContainerAcl($this->containerName, $acl);

		$pEndpoint = (string) self::$blobRestProxy->getPsrPrimaryUri();

		$proxy =
			BlobRestProxy::createContainerAnonymousAccess(
				$pEndpoint,
			);

		$result = self::$blobRestProxy->listBlobs($this->containerName);
		self::assertCount(0, $result->getBlobs());
		$blob = TestResources::getInterestingName('b');
		self::$blobRestProxy->createBlockBlob($this->containerName, $blob, 'test content');
		$result = self::$blobRestProxy->listBlobs($this->containerName);
		self::assertCount(1, $result->getBlobs());
		$content = stream_get_contents($proxy->getBlob($this->containerName, $blob)->getContentStream());
		self::assertEquals('test content', $content);
		self::$blobRestProxy->deleteBlob($this->containerName, $blob);
		$result = self::$blobRestProxy->listBlobs($this->containerName);
		self::assertCount(0, $result->getBlobs());
		try {
			$proxy->listBlobs($this->containerName);
			self::fail('Anonymous access should only permit reading individual blobs.');
		} catch (ServiceException $e) {
			self::assertContains($e->getCode(), [403, 404]);
		}
	}
}
