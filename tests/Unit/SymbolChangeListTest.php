<?php declare(strict_types = 1);

namespace Tests\Unit;

use Shredio\FmpClient\Payload\SymbolChange;
use Shredio\FmpClient\SymfonyFmpClient;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Tests\TestCase;

final class SymbolChangeListTest extends TestCase
{

	public function testSymbolChangeList(): void
	{
		$client = $this->createClient(__DIR__ . '/fixtures/symbol-change.json');

		$symbolChanges = iterator_to_array($client->symbolChangeList());

		$this->assertNotEmpty($symbolChanges);
		$this->assertSame((new SymbolChange(
			date: '2025-08-15',
			companyName: 'USBC, Inc. Common Stock',
			oldSymbol: 'KNW',
			newSymbol: 'USBC',
		))->toArray(), $symbolChanges[0]->toArray());
	}

	public function testSymbolChangeListSendsTheLimit(): void
	{
		$requestedUrls = [];
		$client = new SymfonyFmpClient(
			new MockHttpClient(static function (string $method, string $url) use (&$requestedUrls): MockResponse {
				$requestedUrls[] = $url;

				return MockResponse::fromFile(__DIR__ . '/fixtures/symbol-change.json');
			}),
			'SECRET',
			strictMode: true,
		);

		iterator_to_array($client->symbolChangeList(10000));

		$this->assertCount(1, $requestedUrls);
		$this->assertStringContainsString('limit=10000', $requestedUrls[0]); // the query also carries the key, whose order is the client's
	}

}