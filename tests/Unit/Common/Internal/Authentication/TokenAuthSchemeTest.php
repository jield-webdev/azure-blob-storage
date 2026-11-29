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

namespace AzureOSS\Storage\Tests\Unit\Common\Internal\Authentication;

use AzureOSS\Storage\Common\Internal\Authentication\TokenAuthScheme;
use AzureOSS\Storage\Common\Internal\Resources;
use AzureOSS\Storage\Tests\Framework\TestResources;
use GuzzleHttp\Psr7\Request;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for TokenAuthScheme class.
 *
 * @see       https://github.com/azure/azure-storage-php
 */
class TokenAuthSchemeTest extends TestCase
{
	public function testSignsRequestsWithTheCurrentToken(): void
	{
		$bearerToken = '';
		$scheme = new TokenAuthScheme($bearerToken);
		$request = new Request('GET', TestResources::URI2);
		self::assertSame(
			'Bearer',
			$scheme->signRequest($request)->getHeaderLine(Resources::AUTHENTICATION),
		);

		$bearerToken = TestResources::ACCOUNT_NAME;
		self::assertSame(
			'Bearer ' . TestResources::ACCOUNT_NAME,
			$scheme->signRequest($request)->getHeaderLine(Resources::AUTHENTICATION),
		);
	}
}
