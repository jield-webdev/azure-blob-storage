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

namespace AzureOSS\Storage\Tests\Unit\Common;

use AzureOSS\Storage\Common\Models\ServiceOptions;

/**
 * Unit tests for class ServiceOptions
 *
 * @see      https://github.com/azure/azure-storage-php
 */
class ServiceOptionsTest extends \PHPUnit\Framework\TestCase
{
	public function testSetGetTimeout()
	{
		// Setup
		$options = new ServiceOptions();
		$value = 10;
		self::assertNull($options->getTimeout());

		// Test
		$options->setTimeout($value);

		// Assert
		self::assertSame('10', $options->getTimeout());
		self::assertSame('10', new ServiceOptions($options)->getTimeout());
	}
}
