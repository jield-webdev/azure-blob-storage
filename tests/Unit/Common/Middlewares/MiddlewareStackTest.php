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

use AzureOSS\Storage\Common\Middlewares\MiddlewareStack;

/**
 * Unit tests for class MiddlewareStack
 *
 * @see      https://github.com/azure/azure-storage-php
 */
class MiddlewareStackTest extends \PHPUnit\Framework\TestCase
{
	public function testPushAndApply(): void
	{
		$stack = new MiddlewareStack();
		$stack->push(static fn(callable $next): callable => static fn(string $value): string => $next($value . 'A'));
		$stack->push(static fn(callable $next): callable => static fn(string $value): string => $next($value . 'B'));

		$handler = $stack->apply(static fn(string $value): string => $value . 'C');

		self::assertSame('ABC', $handler(''));
	}
}
