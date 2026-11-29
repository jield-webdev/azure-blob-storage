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

use AzureOSS\Storage\Blob\Models\CreateContainerOptions;
use AzureOSS\Storage\Common\Exceptions\ServiceException;

abstract class FunctionalTestBase extends IntegrationTestBase
{
	#[\Override]
	public function setUp(): void
	{
		parent::setUp();
		BlobServiceFunctionalTestData::setupData($this->restProxy->getAccountName());

		foreach (BlobServiceFunctionalTestData::$testContainerNames as $name) {
			$this->createContainer($name, new CreateContainerOptions());
		}

		try {
			$this->restProxy->getContainerProperties('$root');
		} catch (ServiceException $e) {
			if ($e->getCode() !== 404) {
				throw $e;
			}
			$this->createContainer('$root', new CreateContainerOptions());
		}
	}
}
