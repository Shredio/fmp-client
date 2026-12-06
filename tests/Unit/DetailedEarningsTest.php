<?php declare(strict_types = 1);

namespace Tests\Unit;

use Shredio\FmpClient\Enum\Period;
use Shredio\FmpClient\Payload\DetailedEarningsCalendarItem;
use Tests\TestCase;

final class DetailedEarningsTest extends TestCase
{

	public function testTheUpcomingReportComesFirstWithItsFiscalPeriod(): void
	{
		$client = $this->createClient(__DIR__ . '/fixtures/detailed-earnings-aapl.json');

		$earnings = iterator_to_array($client->detailedEarnings('AAPL'));

		$this->assertCount(166, $earnings);
		$this->assertSame((new DetailedEarningsCalendarItem(
			symbol: 'AAPL',
			date: '2027-02-04',
			epsActual: null,
			epsEstimated: 2.94,
			revenueActual: null,
			revenueEstimated: 156056600000,
			time: 'amc',
			periodEnding: '2026-12-26',
			fiscalPeriod: Period::Q1,
			fiscalYear: 2027,
			confirmed: false,
			lastUpdated: '2026-12-02',
		))->toArray(), $earnings[0]->toArray());
	}

	public function testAReportedQuarterCarriesThePeriodItReports(): void
	{
		$client = $this->createClient(__DIR__ . '/fixtures/detailed-earnings-aapl.json');

		$earnings = iterator_to_array($client->detailedEarnings('AAPL'));

		$this->assertSame((new DetailedEarningsCalendarItem(
			symbol: 'AAPL',
			date: '2026-11-02',
			epsActual: 2.05,
			epsEstimated: 1.99,
			revenueActual: 114477000000,
			revenueEstimated: 113404200000,
			time: 'amc',
			periodEnding: '2026-09-26',
			fiscalPeriod: Period::Q4,
			fiscalYear: 2026,
			confirmed: true,
			lastUpdated: '2026-12-01',
		))->toArray(), $earnings[1]->toArray());
	}

	public function testTheOldestReportHasNoTimeAndNoEstimates(): void
	{
		$client = $this->createClient(__DIR__ . '/fixtures/detailed-earnings-aapl.json');

		$earnings = iterator_to_array($client->detailedEarnings('AAPL'));
		$oldest = $earnings[array_key_last($earnings)];

		$this->assertSame(
			['1985-09-30', null, '1985-09-30', null, false],
			[$oldest->date, $oldest->time, $oldest->periodEnding, $oldest->epsEstimated, $oldest->confirmed],
		);
	}

}
