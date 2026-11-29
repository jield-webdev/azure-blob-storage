<?php

declare(strict_types=1);

namespace AzureOSS\Storage\Tests\Unit\Blob;

use AzureOSS\Storage\Blob\BlobRestProxy;
use AzureOSS\Storage\Blob\Models\AccessCondition;
use AzureOSS\Storage\Blob\Models\BlobServiceOptions;
use AzureOSS\Storage\Blob\Models\CreateBlockBlobOptions;
use AzureOSS\Storage\Blob\Models\GetBlobOptions;
use AzureOSS\Storage\Common\Exceptions\ServiceException;
use AzureOSS\Storage\Common\Models\Range;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Promise\Utils;
use GuzzleHttp\Psr7\Query;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

final class BlobTransferTest extends TestCase
{
	/** @var list<RequestInterface> */
	private array $requests = [];

	public function testDownloadWritesBinaryContentAndReleasesStream(): void
	{
		$content = "hello\x00\n";
		$client = $this->createClient(
			new Response(
				200,
				[
					'Content-Length' => (string) strlen($content),
					'x-ms-meta-kind' => 'sample',
				],
				$content,
			),
		);

		$path = tempnam(sys_get_temp_dir(), 'blob-download-');
		self::assertIsString($path);
		try {
			$result = $client->saveBlobToFile($path, 'container', 'blob');

			self::assertSame($content, file_get_contents($path));
			self::assertSame(['kind' => 'sample'], $result->getMetadata());
			self::assertNull($result->getContentStream());
		} finally {
			unlink($path);
		}
	}

	public function testDownloadHttpFailurePreservesDestination(): void
	{
		$client = $this->createClient(new Response(404));
		$path = tempnam(sys_get_temp_dir(), 'blob-download-');
		self::assertIsString($path);

		try {
			file_put_contents($path, 'previous data');
			$this->expectException(ServiceException::class);
			$this->expectExceptionCode(404);
			$client->saveBlobToFile($path, 'container', 'missing');
		} finally {
			$contents = file_get_contents($path);
			unlink($path);
			self::assertSame('previous data', $contents);
		}
	}

	public function testMultipartUploadUsesDistinctBlockIdsForEachUpload(): void
	{
		$response = new Response(201, ['ETag' => '"blob"']);
		$client = $this->createClient($response, $response, $response, $response, $response, $response);
		$client->setSingleBlobUploadThresholdInBytes(3);
		$options = new CreateBlockBlobOptions();
		$options->setTimeout('15');

		$client->createBlockBlob('container', 'blob', 'abcdef', $options);
		$client->createBlockBlob('container', 'blob', 'ghijkl', $options);

		self::assertCount(6, $this->requests);
		foreach ($this->requests as $request) {
			self::assertSame('15', Query::parse($request->getUri()->getQuery())['timeout'] ?? null);
		}
		$firstBlockId = Query::parse($this->requests[0]->getUri()->getQuery())['blockid'] ?? null;
		$secondBlockId = Query::parse($this->requests[1]->getUri()->getQuery())['blockid'] ?? null;
		$nextUploadFirstId = Query::parse($this->requests[3]->getUri()->getQuery())['blockid'] ?? null;
		self::assertIsString($firstBlockId);
		self::assertIsString($secondBlockId);
		self::assertIsString($nextUploadFirstId);
		self::assertNotSame($firstBlockId, $secondBlockId);
		self::assertNotSame($firstBlockId, $nextUploadFirstId);
		self::assertStringContainsString(
			"<Uncommitted>{$firstBlockId}</Uncommitted>",
			(string) $this->requests[2]->getBody(),
		);
		self::assertStringContainsString(
			"<Uncommitted>{$secondBlockId}</Uncommitted>",
			(string) $this->requests[2]->getBody(),
		);
	}

	public function testMultipartFailureRejectsPromiseWithoutCommitting(): void
	{
		$client = $this->createClient(new Response(409), new Response(201));
		$client->setSingleBlobUploadThresholdInBytes(3);

		$promise = $client->createBlockBlobAsync('container', 'blob', 'abcdef');
		Utils::queue()->run();

		self::assertSame(PromiseInterface::REJECTED, $promise->getState());
		self::assertCount(2, $this->requests);
		self::assertSame('block', Query::parse($this->requests[1]->getUri()->getQuery())['comp'] ?? null);
		$this->expectException(ServiceException::class);
		$this->expectExceptionCode(409);
		$promise->wait();
	}

	public function testAcquireLeasePreservesOptionsForBlobNamedZero(): void
	{
		$client = $this->createClient(new Response(201, ['x-ms-lease-id' => 'new-lease']));
		$options = new BlobServiceOptions();
		$options->setAccessConditions(AccessCondition::ifMatch('"expected"'));
		$options->setTimeout('15');

		$result = $client->acquireLease('container', '0', options: $options);

		self::assertSame('new-lease', $result->getLeaseId());
		$request = $this->requests[0];
		self::assertSame('/container/0', $request->getUri()->getPath());
		self::assertSame('"expected"', $request->getHeaderLine('If-Match'));
		self::assertSame(['comp' => 'lease', 'timeout' => '15'], Query::parse($request->getUri()->getQuery()));
	}

	public function testListBlobsFromRootWithEmptyXmlElements(): void
	{
		$xml =
			'<EnumerationResults ContainerName="$root">'
			. '<Prefix/><Marker/><NextMarker/><MaxResults/><Delimiter/><Blobs/>'
			. '</EnumerationResults>';
		$client = $this->createClient(new Response(200, [], $xml));

		$result = $client->listBlobs('');

		self::assertSame('/$root', $this->requests[0]->getUri()->getPath());
		self::assertSame('$root', $result->getContainerName());
		self::assertSame([], $result->getBlobs());
		self::assertNull($result->getPrefix());
		self::assertNull($result->getNextMarker());
	}

	public function testEndOnlyRangeStartsAtZero(): void
	{
		$client = $this->createClient(new Response(206, ['Content-Length' => '3'], 'abc'));
		$options = new GetBlobOptions();
		$options->setRange(new Range(null, 2));

		$result = $client->getBlob('', 'blob', $options);

		$content = $result->getContentStream();
		self::assertIsResource($content);
		try {
			self::assertSame('abc', stream_get_contents($content));
			self::assertSame('/$root/blob', $this->requests[0]->getUri()->getPath());
			self::assertSame('bytes=0-2', $this->requests[0]->getHeaderLine('Range'));
		} finally {
			fclose($content);
		}
	}

	private function createClient(Response ...$responses): BlobRestProxy
	{
		$mock = new MockHandler($responses);
		$handler = function (RequestInterface $request, array $options) use ($mock): PromiseInterface {
			$this->requests[] = $request;
			return $mock($request, $options);
		};

		return new BlobRestProxy(
			'https://account.example.com',
			'https://account-secondary.example.com',
			'account',
			['http' => ['handler' => $handler]],
		);
	}
}
