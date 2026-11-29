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

namespace AzureOSS\Storage\Tests\Unit\Blob;

use AzureOSS\Storage\Blob\BlobRestProxy;
use AzureOSS\Storage\Blob\Internal\IBlob;
use AzureOSS\Storage\Blob\Models\AccessCondition;
use AzureOSS\Storage\Common\Internal\Resources;
use PHPUnit\Framework\TestCase;

class BlobRestProxyTest extends TestCase
{
	private const string CONNECTION_STRING = 'DefaultEndpointsProtocol=https;AccountName=myaccount;AccountKey=a2V5';

	public function testBuildForBlob()
	{
		// Test
		$blobRestProxy = BlobRestProxy::createBlobService(self::CONNECTION_STRING);

		// Assert
		self::assertInstanceOf(IBlob::class, $blobRestProxy);
	}

	public function testBuildForExplicitBlobEndpointWithSas(): void
	{
		$proxy = BlobRestProxy::createBlobService('BlobEndpoint=https://storage.example;SharedAccessSignature=sr=c');

		self::assertNull($proxy->getAccountName());
	}

	public function testBuildForAnonymousAccess()
	{
		$pEndpoint = sprintf(
			'%s://%s%s',
			Resources::HTTP_SCHEME,
			'myaccount.',
			Resources::BLOB_BASE_DNS_NAME,
		);

		$blobRestProxy =
			BlobRestProxy::createContainerAnonymousAccess(
				$pEndpoint,
			);

		self::assertInstanceOf(IBlob::class, $blobRestProxy);
		self::assertEquals('myaccount', $blobRestProxy->getAccountName());
	}

	public function testListBlobsNull()
	{
		$this->expectException(\InvalidArgumentException::class);
		$this->expectExceptionMessage('can\'t be NULL.');

		BlobRestProxy::createBlobService(self::CONNECTION_STRING)->listBlobs(null);
	}

	public function testCreateContainerAsyncWithInvalidParameters()
	{
		$this->expectException(\InvalidArgumentException::class);
		$this->expectExceptionMessage('should be of type \'string\'');

		BlobRestProxy::createBlobService(self::CONNECTION_STRING)->createContainerAsync([]);
	}

	public function testAddOptionalAccessContitionHeader()
	{
		// Setup
		$expectedHeader = Resources::IF_MATCH;
		$expectedValue = '0x8CAFB82EFF70C46';
		$accessCondition = AccessCondition::ifMatch($expectedValue);
		$headers = ['Header1' => 'Value1', 'Header2' => 'Value2'];

		// Test
		$actual = BlobRestProxy::createBlobService(
			self::CONNECTION_STRING,
		)->addOptionalAccessConditionHeader($headers, [$accessCondition]);

		// Assert
		self::assertCount(3, $actual);
		self::assertEquals($expectedValue, $actual[$expectedHeader]);
	}

	public function testAddOptionalSourceAccessContitionHeader()
	{
		// Setup
		$expectedHeader = Resources::X_MS_SOURCE_IF_MATCH;
		$expectedValue = '0x8CAFB82EFF70C46';
		$accessCondition = AccessCondition::ifMatch($expectedValue);
		$headers = ['Header1' => 'Value1', 'Header2' => 'Value2'];

		// Test
		$actual = BlobRestProxy::createBlobService(
			self::CONNECTION_STRING,
		)->addOptionalSourceAccessConditionHeader($headers, [$accessCondition]);

		// Assert
		self::assertCount(3, $actual);
		self::assertEquals($expectedValue, $actual[$expectedHeader]);
	}
}
