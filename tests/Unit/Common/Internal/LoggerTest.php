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

namespace AzureOSS\Storage\Tests\Unit\Common\Internal;

use AzureOSS\Storage\Common\Logger;

/**
 * Unit tests for class Logger
 *
 * @see      https://github.com/azure/azure-storage-php
 */
class LoggerTest extends \PHPUnit\Framework\TestCase
{
	private string $logPath;

	#[\Override]
	protected function setUp(): void
	{
		$path = tempnam(sys_get_temp_dir(), 'az-blob-log-');
		self::assertIsString($path);
		$this->logPath = $path;
		Logger::setLogFile($path);
	}

	#[\Override]
	protected function tearDown(): void
	{
		if (isset($this->logPath)) {
			unlink($this->logPath);
		}
	}

	public function testLogWithArray()
	{
		// Setup
		$tip = 'This is array';
		$expected = "{$tip}\nArray\n(\n)\n";

		// Test
		Logger::log([], $tip);

		// Assert
		$actual = file_get_contents($this->logPath);
		self::assertEquals($expected, $actual);
	}

	public function testLogWithString()
	{
		// Setup
		$tip = 'This is string';
		$expected = "{$tip}\nI'm a string\n";

		// Test
		Logger::log('I\'m a string', $tip);

		// Assert
		$actual = file_get_contents($this->logPath);
		self::assertEquals($expected, $actual);
	}
}
