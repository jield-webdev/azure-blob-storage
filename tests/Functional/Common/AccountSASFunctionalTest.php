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

namespace AzureOSS\Storage\Tests\Functional\Common;

use AzureOSS\Storage\Blob\BlobRestProxy;
use AzureOSS\Storage\Blob\Models\ListContainersOptions;
use AzureOSS\Storage\Common\SharedAccessSignatureHelper;
use AzureOSS\Storage\Tests\Framework\SASFunctionalTestBase;

final class AccountSASFunctionalTest extends SASFunctionalTestBase
{
	public function testAccountSasAllowsBlobLifecycle(): void
	{
		$proxy = $this->createAccountSasProxy('rwdlc');
		$container = $this->createTestContainer($proxy);

		$options = new ListContainersOptions();
		$options->setPrefix($container);
		$containers = $proxy->listContainers($options)->getContainers();
		self::assertCount(1, $containers);
		self::assertSame($container, $containers[0]->getName());

		$content = 'account SAS content';
		$proxy->createBlockBlob($container, 'blob', $content);
		$this->assertBlobContent($proxy, $container, 'blob', $content);

		$proxy->deleteBlob($container, 'blob');
		$proxy->deleteContainer($container);
		self::assertSame([], $proxy->listContainers($options)->getContainers());
	}

	public function testAccountSasForAnotherServiceCannotListContainers(): void
	{
		$queueProxy = $this->createAccountSasProxy('l', 'q');

		$this->assertSasForbidden($queueProxy->listContainers(...), 'AuthorizationServiceMismatch');
	}

	public function testAccountSasWithoutServiceResourceCannotListContainers(): void
	{
		$objectProxy = $this->createAccountSasProxy('l', 'b', 'o');

		$this->assertSasForbidden($objectProxy->listContainers(...), 'AuthorizationResourceTypeMismatch');
	}

	public function testAccountSasWithoutReadOrDeletePermissionRejectsBlobOperations(): void
	{
		$container = $this->createTestContainer();
		$writeProxy = $this->createAccountSasProxy('wc');
		$writeProxy->createBlockBlob($container, 'blob', 'write-only SAS content');

		$this->assertSasForbidden(
			static fn() => $writeProxy->getBlob($container, 'blob'),
			'AuthorizationPermissionMismatch',
		);
		$this->assertSasForbidden(
			static fn() => $writeProxy->deleteBlob($container, 'blob'),
			'AuthorizationPermissionMismatch',
		);
	}

	private function createAccountSasProxy(
		string $permissions,
		string $service = 'b',
		string $resources = 'sco',
	): BlobRestProxy {
		$helper = new SharedAccessSignatureHelper($this->accountName, $this->accountKey);

		return $this->createProxyWithSAS($helper->generateAccountSharedAccessSignatureToken(
			'2016-05-31',
			$permissions,
			$service,
			$resources,
			$this->sasExpiry(),
		));
	}
}
