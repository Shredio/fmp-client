<?php declare(strict_types = 1);

namespace Shredio\FmpClient;

use DateInterval;
use DateTimeImmutable;
use InvalidArgumentException;
use LogicException;
use Psr\Log\LoggerInterface;
use SensitiveParameter;
use Shredio\FmpClient\Calendar\FmpCalendarPaginator;
use Shredio\FmpClient\Config\HttpClientRetryConfiguration;
use Shredio\FmpClient\Converter\LenientAndEmptyNumberConverter;
use Shredio\FmpClient\Converter\RepresentableNumberConverter;
use Shredio\FmpClient\Enum\Period;
use Shredio\FmpClient\Enum\PeriodQuery;
use Shredio\FmpClient\Enum\StockIndex;
use Shredio\FmpClient\Enum\TimeInterval;
use Shredio\FmpClient\Exception\UnexpectedResponseContentExceptionHandler;
use Shredio\FmpClient\Mapper\ActivelyTradingMapper;
use Shredio\FmpClient\Mapper\AnalystEstimateMapper;
use Shredio\FmpClient\Mapper\AvailableExchangeMapper;
use Shredio\FmpClient\Mapper\BalanceSheetStatementGrowthBulkMapper;
use Shredio\FmpClient\Mapper\BalanceSheetStatementGrowthMapper;
use Shredio\FmpClient\Mapper\BalanceSheetStatementMapper;
use Shredio\FmpClient\Mapper\BatchExchangeDetailedQuoteMapper;
use Shredio\FmpClient\Mapper\BatchExchangeQuoteMapper;
use Shredio\FmpClient\Mapper\BatchForexQuoteMapper;
use Shredio\FmpClient\Mapper\CashFlowStatementGrowthBulkMapper;
use Shredio\FmpClient\Mapper\CashFlowStatementGrowthMapper;
use Shredio\FmpClient\Mapper\CashFlowStatementMapper;
use Shredio\FmpClient\Mapper\CompanyProfileMapper;
use Shredio\FmpClient\Mapper\CryptocurrencyMapper;
use Shredio\FmpClient\Mapper\DelistedCompanyMapper;
use Shredio\FmpClient\Mapper\DetailedEarningsCalendarItemMapper;
use Shredio\FmpClient\Mapper\DividendMapper;
use Shredio\FmpClient\Mapper\DiscountedCashFlowMapper;
use Shredio\FmpClient\Mapper\EarningCallTranscriptDateMapper;
use Shredio\FmpClient\Mapper\EarningCallTranscriptMapper;
use Shredio\FmpClient\Mapper\EarningsCalendarItemMapper;
use Shredio\FmpClient\Mapper\EarningsSurpriseMapper;
use Shredio\FmpClient\Mapper\EconomicCalendarItemMapper;
use Shredio\FmpClient\Mapper\EodQuoteMapper;
use Shredio\FmpClient\Mapper\EtfCountryWeightingMapper;
use Shredio\FmpClient\Mapper\EtfHoldingBulkMapper;
use Shredio\FmpClient\Mapper\EtfHoldingMapper;
use Shredio\FmpClient\Mapper\EtfInfoMapper;
use Shredio\FmpClient\Mapper\EtfMapper;
use Shredio\FmpClient\Mapper\EtfSectorWeightingMapper;
use Shredio\FmpClient\Mapper\ExchangeMarketHoursMapper;
use Shredio\FmpClient\Mapper\FinancialGrowthMapper;
use Shredio\FmpClient\Mapper\FinancialStatementSymbolMapper;
use Shredio\FmpClient\Mapper\GradeMapper;
use Shredio\FmpClient\Mapper\GradeNewsMapper;
use Shredio\FmpClient\Mapper\GradesConsensusMapper;
use Shredio\FmpClient\Mapper\GradesHistoricalMapper;
use Shredio\FmpClient\Mapper\HistoricalChartMapper;
use Shredio\FmpClient\Mapper\HistoricalIndexConstituentMapper;
use Shredio\FmpClient\Mapper\HistoricalPriceEodLightMapper;
use Shredio\FmpClient\Mapper\HistoricalPriceEodMapper;
use Shredio\FmpClient\Mapper\HistoricalPriceEodNonSplitAdjustedMapper;
use Shredio\FmpClient\Mapper\HolidayByExchangeMapper;
use Shredio\FmpClient\Mapper\HouseTradeMapper;
use Shredio\FmpClient\Mapper\IncomeStatementGrowthBulkMapper;
use Shredio\FmpClient\Mapper\IncomeStatementGrowthMapper;
use Shredio\FmpClient\Mapper\IncomeStatementMapper;
use Shredio\FmpClient\Mapper\IndexConstituentMapper;
use Shredio\FmpClient\Mapper\IndexMapper;
use Shredio\FmpClient\Mapper\InsiderTradeMapper;
use Shredio\FmpClient\Mapper\InsiderTradeStatisticsMapper;
use Shredio\FmpClient\Mapper\InstitutionalHolderMapper;
use Shredio\FmpClient\Mapper\InstitutionalOwnershipFilingMapper;
use Shredio\FmpClient\Mapper\InstitutionalPositionsSummaryMapper;
use Shredio\FmpClient\Mapper\IpoCalendarItemMapper;
use Shredio\FmpClient\Mapper\IpoProspectusMapper;
use Shredio\FmpClient\Mapper\IsinSearchResultMapper;
use Shredio\FmpClient\Mapper\KeyExecutiveMapper;
use Shredio\FmpClient\Mapper\KeyMetricsMapper;
use Shredio\FmpClient\Mapper\KeyMetricsTtmMapper;
use Shredio\FmpClient\Mapper\LatestEarningCallTranscriptMapper;
use Shredio\FmpClient\Mapper\LatestFinancialStatementMapper;
use Shredio\FmpClient\Mapper\LatestHouseTradeMapper;
use Shredio\FmpClient\Mapper\LatestSenateTradeMapper;
use Shredio\FmpClient\Mapper\MarketCapitalizationMapper;
use Shredio\FmpClient\Mapper\MarketRiskPremiumMapper;
use Shredio\FmpClient\Mapper\PressReleaseMapper;
use Shredio\FmpClient\Mapper\PriceTargetConsensusMapper;
use Shredio\FmpClient\Mapper\PriceTargetNewsMapper;
use Shredio\FmpClient\Mapper\PriceTargetSummaryMapper;
use Shredio\FmpClient\Mapper\QuoteMapper;
use Shredio\FmpClient\Mapper\RatingMapper;
use Shredio\FmpClient\Mapper\RatiosMapper;
use Shredio\FmpClient\Mapper\RatiosTtmMapper;
use Shredio\FmpClient\Mapper\RevenueGeographicSegmentationMapper;
use Shredio\FmpClient\Mapper\RevenueProductSegmentationMapper;
use Shredio\FmpClient\Mapper\PeersBulkMapper;
use Shredio\FmpClient\Mapper\ScoresMapper;
use Shredio\FmpClient\Mapper\SenateTradeMapper;
use Shredio\FmpClient\Mapper\SharesFloatMapper;
use Shredio\FmpClient\Mapper\StockMapper;
use Shredio\FmpClient\Mapper\StockSplitMapper;
use Shredio\FmpClient\Mapper\StockNewsMapper;
use Shredio\FmpClient\Mapper\SymbolChangeMapper;
use Shredio\FmpClient\Mapper\TreasuryRateMapper;
use Shredio\FmpClient\Payload\ActivelyTrading;
use Shredio\FmpClient\Payload\AnalystEstimate;
use Shredio\FmpClient\Payload\AvailableExchange;
use Shredio\FmpClient\Payload\BalanceSheetStatement;
use Shredio\FmpClient\Payload\BalanceSheetStatementGrowth;
use Shredio\FmpClient\Payload\BalanceSheetStatementGrowthBulk;
use Shredio\FmpClient\Payload\BatchExchangeDetailedQuote;
use Shredio\FmpClient\Payload\BatchExchangeQuote;
use Shredio\FmpClient\Payload\BatchForexQuote;
use Shredio\FmpClient\Payload\CashFlowStatement;
use Shredio\FmpClient\Payload\CashFlowStatementGrowth;
use Shredio\FmpClient\Payload\CashFlowStatementGrowthBulk;
use Shredio\FmpClient\Payload\CompanyProfile;
use Shredio\FmpClient\Payload\Cryptocurrency;
use Shredio\FmpClient\Payload\DelistedCompany;
use Shredio\FmpClient\Payload\DiscountedCashFlow;
use Shredio\FmpClient\Payload\DetailedEarningsCalendarItem;
use Shredio\FmpClient\Payload\Dividend;
use Shredio\FmpClient\Payload\EarningCallTranscript;
use Shredio\FmpClient\Payload\EarningCallTranscriptDate;
use Shredio\FmpClient\Payload\EarningsCalendarItem;
use Shredio\FmpClient\Payload\EarningsSurprise;
use Shredio\FmpClient\Payload\EconomicCalendarItem;
use Shredio\FmpClient\Payload\EodQuote;
use Shredio\FmpClient\Payload\Etf;
use Shredio\FmpClient\Payload\EtfCountryWeighting;
use Shredio\FmpClient\Payload\EtfHolding;
use Shredio\FmpClient\Payload\EtfHoldingBulk;
use Shredio\FmpClient\Payload\EtfInfo;
use Shredio\FmpClient\Payload\EtfSectorWeighting;
use Shredio\FmpClient\Payload\ExchangeMarketHours;
use Shredio\FmpClient\Payload\FinancialGrowth;
use Shredio\FmpClient\Payload\FinancialStatementSymbol;
use Shredio\FmpClient\Payload\Grade;
use Shredio\FmpClient\Payload\GradeNews;
use Shredio\FmpClient\Payload\GradesConsensus;
use Shredio\FmpClient\Payload\GradesHistorical;
use Shredio\FmpClient\Payload\HistoricalChart;
use Shredio\FmpClient\Payload\HistoricalIndexConstituent;
use Shredio\FmpClient\Payload\HistoricalPriceEod;
use Shredio\FmpClient\Payload\HistoricalPriceEodLight;
use Shredio\FmpClient\Payload\HistoricalPriceEodNonSplitAdjusted;
use Shredio\FmpClient\Payload\HolidayByExchange;
use Shredio\FmpClient\Payload\HouseTrade;
use Shredio\FmpClient\Payload\IncomeStatement;
use Shredio\FmpClient\Payload\IncomeStatementGrowth;
use Shredio\FmpClient\Payload\IncomeStatementGrowthBulk;
use Shredio\FmpClient\Payload\Index;
use Shredio\FmpClient\Payload\IndexConstituent;
use Shredio\FmpClient\Payload\InsiderTrade;
use Shredio\FmpClient\Payload\InsiderTradeStatistics;
use Shredio\FmpClient\Payload\InstitutionalHolder;
use Shredio\FmpClient\Payload\InstitutionalOwnershipFiling;
use Shredio\FmpClient\Payload\InstitutionalPositionsSummary;
use Shredio\FmpClient\Payload\IpoCalendarItem;
use Shredio\FmpClient\Payload\IpoProspectus;
use Shredio\FmpClient\Payload\IsinSearchResult;
use Shredio\FmpClient\Payload\KeyExecutive;
use Shredio\FmpClient\Payload\KeyMetrics;
use Shredio\FmpClient\Payload\KeyMetricsTtm;
use Shredio\FmpClient\Payload\LatestEarningCallTranscript;
use Shredio\FmpClient\Payload\LatestFinancialStatement;
use Shredio\FmpClient\Payload\LatestHouseTrade;
use Shredio\FmpClient\Payload\LatestSenateTrade;
use Shredio\FmpClient\Payload\MarketCapitalization;
use Shredio\FmpClient\Payload\MarketRiskPremium;
use Shredio\FmpClient\Payload\PeersBulk;
use Shredio\FmpClient\Payload\PressRelease;
use Shredio\FmpClient\Payload\PriceTargetConsensus;
use Shredio\FmpClient\Payload\PriceTargetNews;
use Shredio\FmpClient\Payload\PriceTargetSummary;
use Shredio\FmpClient\Payload\Quote;
use Shredio\FmpClient\Payload\Rating;
use Shredio\FmpClient\Payload\Ratios;
use Shredio\FmpClient\Payload\RatiosTtm;
use Shredio\FmpClient\Payload\RevenueGeographicSegmentation;
use Shredio\FmpClient\Payload\RevenueProductSegmentation;
use Shredio\FmpClient\Payload\Scores;
use Shredio\FmpClient\Payload\SenateTrade;
use Shredio\FmpClient\Payload\SharesFloat;
use Shredio\FmpClient\Payload\Stock;
use Shredio\FmpClient\Payload\StockSplit;
use Shredio\FmpClient\Payload\StockNews;
use Shredio\FmpClient\Payload\SymbolChange;
use Shredio\FmpClient\Payload\TreasuryRate;
use Shredio\FmpClient\Promise\FmpPromise;
use Shredio\TypeSchema\Config\TypeConfig;
use Shredio\TypeSchema\Context\SourceFormat;
use Shredio\TypeSchema\Conversion\ConfigurableConversionStrategy;
use Shredio\TypeSchema\Conversion\ConversionStrategyFactory;
use Shredio\TypeSchema\Conversion\Converter\Array\LenientArrayConverter;
use Shredio\TypeSchema\Conversion\Converter\Bool\LenientBoolConverter;
use Shredio\TypeSchema\Conversion\Converter\Bool\StrictBoolConverter;
use Shredio\TypeSchema\Conversion\Converter\Null\LenientNullConverter;
use Shredio\TypeSchema\Conversion\Converter\Number\JsonNumberConverter;
use Shredio\TypeSchema\Conversion\Converter\Number\LenientNumberConverter;
use Shredio\TypeSchema\Conversion\Converter\String\LenientStringConverter;
use Shredio\TypeSchema\Conversion\Converter\String\StrictStringConverter;
use Shredio\TypeSchema\Conversion\Object\LenientObjectSupervisor;
use Shredio\TypeSchema\Issue\Report\TypeSchemaErrorFormatter;
use Shredio\TypeSchema\Result\Failure;
use Shredio\TypeSchema\Types\Type;
use Shredio\TypeSchema\TypeSchemaProcessor;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpClient\Retry\GenericRetryStrategy;
use Symfony\Component\HttpClient\RetryableHttpClient;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

final readonly class SymfonyFmpClient implements FmpClient
{

	/**
	 * Longest list of symbols, as encoded in the query string, sent in one batch request. The API rejects a URL of
	 * 10 kB with HTTP 414, a URL of 8 kB still passes.
	 */
	private const int MaxBatchSymbolsQueryLength = 7500;

	private Parser\LargeResponseParser $largeResponseParser;

	private Parser\SmallResponseParser $smallResponseParser;

	private TypeSchemaProcessor $schemaProcessor;

	private TypeConfig $csvTypeConfig;

	private TypeConfig $jsonTypeConfig;

	private HttpClientInterface $httpClient;

	public function __construct(
		HttpClientInterface $httpClient,
		#[SensitiveParameter]
		private string $secret,
		private ?UnexpectedResponseContentExceptionHandler $invalidArgumentHandler = null,
		private bool $strictMode = false,
		private bool $builtInJsonParser = false,
		?HttpClientRetryConfiguration $retryConfiguration = new HttpClientRetryConfiguration(),
	)
	{
		if ($retryConfiguration === null) {
			$this->httpClient = $httpClient;
		} else {
			$this->httpClient = new RetryableHttpClient(
				$httpClient,
				new GenericRetryStrategy(delayMs: $retryConfiguration->delayMs, multiplier: $retryConfiguration->multiplier),
				$retryConfiguration->maxRetries,
			);
		}

		$this->largeResponseParser = new Parser\LargeResponseParser();
		$this->smallResponseParser = new Parser\SmallResponseParser();
		$this->schemaProcessor = TypeSchemaProcessor::createDefault();
		$this->csvTypeConfig = new TypeConfig(ConversionStrategyFactory::lenient(), options: [
			SourceFormat::class => new SourceFormat('csv'),
		]);
		$this->jsonTypeConfig = new TypeConfig(new ConfigurableConversionStrategy(
			new StrictStringConverter(),
			new JsonNumberConverter(),
			new StrictBoolConverter(),
			new LenientNullConverter(),
			new LenientArrayConverter(),
			new LenientObjectSupervisor(),
		), options: [
			SourceFormat::class => new SourceFormat('json'),
		]);
	}

	public function withStrictMode(bool $strictMode): self
	{
		return new self(
			$this->httpClient,
			$this->secret,
			$this->invalidArgumentHandler,
			$strictMode,
			$this->builtInJsonParser,
			retryConfiguration: null,
		);
	}

	public function withRetryConfiguration(HttpClientRetryConfiguration $config): self
	{
		return new self(
			$this->httpClient,
			$this->secret,
			$this->invalidArgumentHandler,
			$this->strictMode,
			$this->builtInJsonParser,
			retryConfiguration: $config,
		);
	}

	/**
	 * Returns a client configured for background tasks (cron jobs, queues) with extended retry settings and more host connections.
	 */
	public function forBackgroundProcessing(): self
	{
		return new self(
			HttpClient::create(maxHostConnections: 100),
			$this->secret,
			$this->invalidArgumentHandler,
			$this->strictMode,
			$this->builtInJsonParser,
			retryConfiguration: new HttpClientRetryConfiguration(1000, 1.5, 4),
		);
	}

	/**
	 * @template TReturn
	 * @param callable(): TReturn $fn
	 * @return FmpPromise<TReturn>
	 */
	public function promise(callable $fn): FmpPromise
	{
		return FmpPromise::run($fn);
	}

	/**
	 * @see https://financialmodelingprep.com/stable/available-exchanges
	 * @return iterable<int, AvailableExchange>
	 */
	public function availableExchanges(): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/available-exchanges');

		foreach ($this->requestJson('stable/available-exchanges') as $item) {
			$object = $this->map(AvailableExchange::class, new AvailableExchangeMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/all-exchange-market-hours
	 * @return iterable<int, ExchangeMarketHours>
	 */
	public function allExchangeMarketHours(): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/all-exchange-market-hours');

		foreach ($this->requestJson('stable/all-exchange-market-hours') as $item) {
			$object = $this->map(ExchangeMarketHours::class, new ExchangeMarketHoursMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/holidays-by-exchange
	 * @return iterable<int, HolidayByExchange>
	 */
	public function holidaysByExchange(
		string $exchange,
		?DateTimeImmutable $from = null,
		?DateTimeImmutable $to = null,
	): iterable
	{
		$query = [
			'exchange' => $exchange,
			'from' => $from?->format('Y-m-d'),
			'to' => $to?->format('Y-m-d'),
		];
		$url = $this->buildUrlWithoutApiKey('stable/holidays-by-exchange', $query);

		foreach ($this->requestJson('stable/holidays-by-exchange', $query) as $item) {
			$object = $this->map(HolidayByExchange::class, new HolidayByExchangeMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/market-risk-premium
	 * @return iterable<int, MarketRiskPremium>
	 */
	public function marketRiskPremium(): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/market-risk-premium');

		foreach ($this->requestJson('stable/market-risk-premium') as $item) {
			$object = $this->map(MarketRiskPremium::class, new MarketRiskPremiumMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/treasury-rates
	 * @return iterable<int, TreasuryRate>
	 */
	public function treasuryRates(): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/treasury-rates');

		foreach ($this->requestJson('stable/treasury-rates') as $item) {
			$object = $this->map(TreasuryRate::class, new TreasuryRateMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/index-list
	 * @return iterable<int, Index>
	 */
	public function indexList(): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/index-list');

		foreach ($this->requestJson('stable/index-list') as $item) {
			$object = $this->map(Index::class, new IndexMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/sp500-constituent
	 * @see https://financialmodelingprep.com/stable/nasdaq-constituent
	 * @see https://financialmodelingprep.com/stable/dowjones-constituent
	 * @return iterable<int, IndexConstituent>
	 */
	public function indexConstituents(StockIndex $index): iterable
	{
		$path = sprintf('stable/%s-constituent', $index->value);
		$url = $this->buildUrlWithoutApiKey($path);

		foreach ($this->requestJson($path) as $item) {
			$object = $this->map(IndexConstituent::class, new IndexConstituentMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/historical-sp500-constituent
	 * @see https://financialmodelingprep.com/stable/historical-nasdaq-constituent
	 * @see https://financialmodelingprep.com/stable/historical-dowjones-constituent
	 * @return iterable<int, HistoricalIndexConstituent>
	 */
	public function historicalIndexConstituents(StockIndex $index): iterable
	{
		$path = sprintf('stable/historical-%s-constituent', $index->value);
		$url = $this->buildUrlWithoutApiKey($path);

		foreach ($this->requestJson($path) as $item) {
			$object = $this->map(HistoricalIndexConstituent::class, new HistoricalIndexConstituentMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/cryptocurrency-list
	 * @return iterable<int, Cryptocurrency>
	 */
	public function cryptocurrencyList(): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/cryptocurrency-list');

		foreach ($this->requestLargeJson('stable/cryptocurrency-list') as $item) {
			$object = $this->map(Cryptocurrency::class, new CryptocurrencyMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/stock-list
	 * @return iterable<int, Stock>
	 */
	public function stockList(): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/stock-list');

		foreach ($this->requestLargeJson('stable/stock-list') as $item) {
			$object = $this->map(Stock::class, new StockMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/actively-trading-list
	 * @return iterable<int, ActivelyTrading>
	 */
	public function activelyTradingList(): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/actively-trading-list');

		foreach ($this->requestLargeJson('stable/actively-trading-list') as $item) {
			$object = $this->map(ActivelyTrading::class, new ActivelyTradingMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/symbol-change
	 * @param positive-int|null $limit
	 * @return iterable<int, SymbolChange>
	 */
	public function symbolChangeList(?int $limit = null): iterable
	{
		$query = $limit === null ? [] : ['limit' => $limit];
		$url = $this->buildUrlWithoutApiKey('stable/symbol-change', $query);

		foreach ($this->requestJson('stable/symbol-change', $query) as $item) {
			$object = $this->map(SymbolChange::class, new SymbolChangeMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/search-isin
	 * @return iterable<int, IsinSearchResult>
	 */
	public function searchIsin(string $isin): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/search-isin', ['isin' => $isin]);

		foreach ($this->requestJson('stable/search-isin', ['isin' => $isin]) as $item) {
			$object = $this->map(IsinSearchResult::class, new IsinSearchResultMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/delisted-companies
	 * @return iterable<int, DelistedCompany>
	 */
	public function delistedCompanies(int $limit = 100, int $page = 0): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/delisted-companies', ['page' => $page, 'limit' => $limit]);

		foreach ($this->requestJson('stable/delisted-companies', ['page' => $page, 'limit' => $limit]) as $item) {
			$object = $this->map(DelistedCompany::class, new DelistedCompanyMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/news/press-releases-latest
	 * @return iterable<int, PressRelease>
	 */
	public function pressReleasesLatest(int $limit, int $page = 0): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/news/press-releases-latest', ['page' => $page, 'limit' => $limit]);

		foreach ($this->requestJson('stable/news/press-releases-latest', ['page' => $page, 'limit' => $limit]) as $item) {
			$object = $this->map(PressRelease::class, new PressReleaseMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/news/stock-latest
	 * @param int<1, 250> $limit
	 * @return iterable<int, StockNews>
	 */
	public function stockNewsLatest(int $limit, int $page = 0): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/news/stock-latest', ['page' => $page, 'limit' => $limit]);

		foreach ($this->requestJson('stable/news/stock-latest', ['page' => $page, 'limit' => $limit]) as $item) {
			$object = $this->map(StockNews::class, new StockNewsMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/profile
	 */
	public function companyProfile(string $symbol): ?CompanyProfile
	{
		$url = $this->buildUrlWithoutApiKey('stable/profile', ['symbol' => $symbol]);

		foreach ($this->requestJson('stable/profile', ['symbol' => $symbol]) as $item) {
			$object = $this->map(CompanyProfile::class, new CompanyProfileMapper(), $item, $url);
			if ($object !== null) {
				return $object;
			}
		}

		return null;
	}

	/**
	 * @see https://financialmodelingprep.com/stable/profile-bulk
	 * @return iterable<int, CompanyProfile>
	 */
	public function companyProfileBulk(): iterable
	{
		for ($part = 0; $part < 100; $part++) {
			$response = $this->request('stable/profile-bulk', ['part' => $part]);

			if ($response->getStatusCode() === 400) {
				return;
			}

			$url = $this->buildUrlWithoutApiKey('stable/profile-bulk', ['part' => $part]);

			foreach ($this->processCsvResponse($response) as $item) {
				$object = $this->map(CompanyProfile::class, new CompanyProfileMapper(), $item, $url, true);
				if ($object !== null) {
					yield $object;
				}
			}
		}

		if ($part === 100) {
			throw new LogicException('Reached maximum number of parts for company profile bulk request.');
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/key-executives
	 * @return iterable<int, KeyExecutive>
	 */
	public function keyExecutives(string $symbol): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/key-executives', ['symbol' => $symbol]);

		foreach ($this->requestJson('stable/key-executives', ['symbol' => $symbol]) as $item) {
			$object = $this->map(KeyExecutive::class, new KeyExecutiveMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/shares-float
	 */
	public function sharesFloat(string $symbol): ?SharesFloat
	{
		$url = $this->buildUrlWithoutApiKey('stable/shares-float', ['symbol' => $symbol]);
		$count = 0;
		$result = null;

		foreach ($this->requestJson('stable/shares-float', ['symbol' => $symbol]) as $item) {
			$count++;
			if ($count > 1) {
				throw new LogicException(sprintf('Expected 0 or 1 record for shares float, got more than 1 for symbol %s', $symbol));
			}

			$object = $this->map(SharesFloat::class, new SharesFloatMapper(), $item, $url);
			if ($object !== null) {
				$result = $object;
			}
		}

		return $result;
	}

	/**
	 * @see https://financialmodelingprep.com/stable/shares-float-all
	 * @param int<1, 5000> $limit
	 * @return iterable<int, SharesFloat>
	 */
	public function sharesFloatAll(int $limit = 1000, int $page = 0): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/shares-float-all', ['page' => $page, 'limit' => $limit]);

		foreach ($this->requestLargeJson('stable/shares-float-all', ['page' => $page, 'limit' => $limit]) as $item) {
			$object = $this->map(SharesFloat::class, new SharesFloatMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/balance-sheet-statement
	 * @param int<1, 1000> $limit
	 * @return iterable<int, BalanceSheetStatement>
	 */
	public function balanceSheetStatement(string $symbol, int $limit = 4, PeriodQuery|Period $period = PeriodQuery::FY): iterable
	{
		$url = $this->buildUrlWithoutApiKey(
			'stable/balance-sheet-statement',
			['symbol' => $symbol, 'limit' => $limit, 'period' => $period->value],
		);

		$config = $this->createJsonTypeConfigForStatements();

		foreach ($this->requestJson('stable/balance-sheet-statement', ['symbol' => $symbol, 'limit' => $limit, 'period' => $period->value]) as $item) {
			$object = $this->map(BalanceSheetStatement::class, new BalanceSheetStatementMapper(), $item, $url, config: $config);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/balance-sheet-statement-bulk
	 * @return iterable<int, BalanceSheetStatement>
	 */
	public function balanceSheetStatementBulk(int $year, Period $period = Period::FY): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/balance-sheet-statement-bulk', ['year' => $year, 'period' => $period->value]);

		$config = $this->createTypeConfigForStatements();
		foreach ($this->requestCsv('stable/balance-sheet-statement-bulk', ['year' => $year, 'period' => $period->value]) as $item) {
			$object = $this->map(BalanceSheetStatement::class, new BalanceSheetStatementMapper(), $item, $url, true, $config);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/balance-sheet-statement-ttm
	 * @param int<1, 1000>|null $limit
	 * @return iterable<int, BalanceSheetStatement>
	 */
	public function balanceSheetStatementTtm(string $symbol, ?int $limit = null): iterable
	{
		$query = ['symbol' => $symbol, 'limit' => $limit];
		$url = $this->buildUrlWithoutApiKey('stable/balance-sheet-statement-ttm', $query);

		$config = $this->createJsonTypeConfigForStatements();

		foreach ($this->requestJson('stable/balance-sheet-statement-ttm', $query) as $item) {
			$object = $this->map(BalanceSheetStatement::class, new BalanceSheetStatementMapper(), $item, $url, config: $config);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/analyst-estimates
	 * @return iterable<int, AnalystEstimate>
	 */
	public function analystEstimates(string $symbol, string $period = 'annual', int $page = 0, int $limit = 6): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/analyst-estimates', [
			'symbol' => $symbol,
			'period' => $period,
			'page' => $page,
			'limit' => $limit,
		]);

		foreach ($this->requestJson('stable/analyst-estimates', [
			'symbol' => $symbol,
			'period' => $period,
			'page' => $page,
			'limit' => $limit,
		]) as $item) {
			$object = $this->map(AnalystEstimate::class, new AnalystEstimateMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/dividends-calendar
	 * @return iterable<int, Dividend>
	 */
	public function dividendsCalendar(DateTimeImmutable $from, DateTimeImmutable $to, ?LoggerInterface $logger = null): iterable
	{
		$paginator = new FmpCalendarPaginator($from, $to);

		do {
			$values = $this->requestLargeJson('stable/dividends-calendar', [
				'from' => $paginator->getFrom()->format('Y-m-d'),
				'to' => $paginator->getTo()->format('Y-m-d'),
			]);
			$lastStringDate = null;
			$count = 0;

			$url = $this->buildUrlWithoutApiKey('stable/dividends-calendar', [
				'from' => $paginator->getFrom()->format('Y-m-d'),
				'to' => $paginator->getTo()->format('Y-m-d'),
			]);

			foreach ($values as $item) {
				$object = $this->map(Dividend::class, new DividendMapper(), $item, $url);
				if ($object !== null) {
					$lastStringDate = $object->date;
					$count++;
					yield $object;
				}
			}
		} while ($paginator->next($count, $lastStringDate, $logger));
	}

	/**
	 * @see https://financialmodelingprep.com/stable/dividends
	 * @param int<1, 1000>|null $limit
	 * @return iterable<int, Dividend>
	 */
	public function dividends(string $symbol, ?int $limit = null): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/dividends', ['symbol' => $symbol, 'limit' => $limit]);

		foreach ($this->requestJson('stable/dividends', ['symbol' => $symbol, 'limit' => $limit]) as $item) {
			$object = $this->map(Dividend::class, new DividendMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/earnings-calendar
	 * @return iterable<int, EarningsCalendarItem>
	 */
	public function earningsCalendar(DateTimeImmutable $from, DateTimeImmutable $to, ?LoggerInterface $logger = null): iterable
	{
		$paginator = new FmpCalendarPaginator($from, $to);

		do {
			$values = $this->requestLargeJson('stable/earnings-calendar', [
				'from' => $paginator->getFrom()->format('Y-m-d'),
				'to' => $paginator->getTo()->format('Y-m-d'),
			]);
			$lastStringDate = null;
			$count = 0;

			$url = $this->buildUrlWithoutApiKey('stable/earnings-calendar', [
				'from' => $paginator->getFrom()->format('Y-m-d'),
				'to' => $paginator->getTo()->format('Y-m-d'),
			]);

			foreach ($values as $item) {
				$object = $this->map(EarningsCalendarItem::class, new EarningsCalendarItemMapper(), $item, $url);
				if ($object !== null) {
					$lastStringDate = $object->date;
					$count++;
					yield $object;
				}
			}
		} while ($paginator->next($count, $lastStringDate, $logger));
	}

	/**
	 * @see https://financialmodelingprep.com/stable/earnings-calendar?includeReportTimes=true
	 * @return iterable<int, DetailedEarningsCalendarItem>
	 */
	public function detailedEarningsCalendar(DateTimeImmutable $from, DateTimeImmutable $to, ?LoggerInterface $logger = null): iterable
	{
		$paginator = new FmpCalendarPaginator($from, $to);

		do {
			$values = $this->requestLargeJson('stable/earnings-calendar', [
				'from' => $paginator->getFrom()->format('Y-m-d'),
				'to' => $paginator->getTo()->format('Y-m-d'),
				'includeReportTimes' => 'true',
			]);
			$lastStringDate = null;
			$count = 0;

			$url = $this->buildUrlWithoutApiKey('stable/earnings-calendar', [
				'from' => $paginator->getFrom()->format('Y-m-d'),
				'to' => $paginator->getTo()->format('Y-m-d'),
				'includeReportTimes' => 'true',
			]);

			foreach ($values as $item) {
				$object = $this->map(DetailedEarningsCalendarItem::class, new DetailedEarningsCalendarItemMapper(), $item, $url);
				if ($object !== null) {
					$lastStringDate = $object->date;
					$count++;
					yield $object;
				}
			}
		} while ($paginator->next($count, $lastStringDate, $logger));
	}

	/**
	 * @see https://financialmodelingprep.com/stable/earnings
	 * @param int<1, 1000>|null $limit
	 * @return iterable<int, EarningsCalendarItem>
	 */
	public function earnings(string $symbol, ?int $limit = null): iterable
	{
		$query = ['symbol' => $symbol, 'limit' => $limit];
		$url = $this->buildUrlWithoutApiKey('stable/earnings', $query);

		foreach ($this->requestJson('stable/earnings', $query) as $item) {
			$object = $this->map(EarningsCalendarItem::class, new EarningsCalendarItemMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/earnings?includeReportTimes=true
	 * @param int<1, 1000>|null $limit
	 * @return iterable<int, DetailedEarningsCalendarItem>
	 */
	public function detailedEarnings(string $symbol, ?int $limit = null): iterable
	{
		$query = ['symbol' => $symbol, 'limit' => $limit, 'includeReportTimes' => 'true'];
		$url = $this->buildUrlWithoutApiKey('stable/earnings', $query);

		foreach ($this->requestJson('stable/earnings', $query) as $item) {
			$object = $this->map(DetailedEarningsCalendarItem::class, new DetailedEarningsCalendarItemMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/earnings-surprises-bulk
	 * @return iterable<int, EarningsSurprise>
	 */
	public function earningsSurprisesBulk(int $year): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/earnings-surprises-bulk', ['year' => $year]);

		foreach ($this->requestCsv('stable/earnings-surprises-bulk', ['year' => $year]) as $item) {
			$object = $this->map(EarningsSurprise::class, new EarningsSurpriseMapper(), $item, $url, true);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/splits
	 * @return iterable<int, StockSplit>
	 */
	public function splits(string $symbol): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/splits', ['symbol' => $symbol]);

		foreach ($this->requestJson('stable/splits', ['symbol' => $symbol]) as $item) {
			$object = $this->map(StockSplit::class, new StockSplitMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/splits-calendar
	 * @return iterable<int, StockSplit>
	 */
	public function splitsCalendar(DateTimeImmutable $from, DateTimeImmutable $to, ?LoggerInterface $logger = null): iterable
	{
		$paginator = new FmpCalendarPaginator($from, $to);

		do {
			$values = $this->requestLargeJson('stable/splits-calendar', [
				'from' => $paginator->getFrom()->format('Y-m-d'),
				'to' => $paginator->getTo()->format('Y-m-d'),
			]);
			$lastStringDate = null;
			$count = 0;

			$url = $this->buildUrlWithoutApiKey('stable/splits-calendar', [
				'from' => $paginator->getFrom()->format('Y-m-d'),
				'to' => $paginator->getTo()->format('Y-m-d'),
			]);

			foreach ($values as $item) {
				$object = $this->map(StockSplit::class, new StockSplitMapper(), $item, $url);
				if ($object !== null) {
					$lastStringDate = $object->date;
					$count++;
					yield $object;
				}
			}
		} while ($paginator->next($count, $lastStringDate, $logger));
	}

	/**
	 * @see https://financialmodelingprep.com/stable/ipos-calendar
	 * @return iterable<int, IpoCalendarItem>
	 */
	public function iposCalendar(DateTimeImmutable $from, DateTimeImmutable $to, ?LoggerInterface $logger = null): iterable
	{
		$paginator = new FmpCalendarPaginator($from, $to);

		do {
			$values = $this->requestLargeJson('stable/ipos-calendar', [
				'from' => $paginator->getFrom()->format('Y-m-d'),
				'to' => $paginator->getTo()->format('Y-m-d'),
			]);
			$lastStringDate = null;
			$count = 0;

			$url = $this->buildUrlWithoutApiKey('stable/ipos-calendar', [
				'from' => $paginator->getFrom()->format('Y-m-d'),
				'to' => $paginator->getTo()->format('Y-m-d'),
			]);

			foreach ($values as $item) {
				$object = $this->map(IpoCalendarItem::class, new IpoCalendarItemMapper(), $item, $url);
				if ($object !== null) {
					$lastStringDate = $object->date;
					$count++;
					yield $object;
				}
			}
		} while ($paginator->next($count, $lastStringDate, $logger));
	}

	/**
	 * @see https://financialmodelingprep.com/stable/ipos-prospectus
	 * @return iterable<int, IpoProspectus>
	 */
	public function iposProspectus(DateTimeImmutable $from, DateTimeImmutable $to): iterable
	{
		$parameters = [
			'from' => $from->format('Y-m-d'),
			'to' => $to->format('Y-m-d'),
		];
		$values = $this->requestLargeJson('stable/ipos-prospectus', $parameters);
		$url = $this->buildUrlWithoutApiKey('stable/ipos-prospectus', $parameters);

		foreach ($values as $item) {
			$object = $this->map(IpoProspectus::class, new IpoProspectusMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/economic-calendar
	 * @return iterable<int, EconomicCalendarItem>
	 */
	public function economicCalendar(DateTimeImmutable $from, DateTimeImmutable $to, ?LoggerInterface $logger = null): iterable
	{
		$paginator = new FmpCalendarPaginator($from, $to);

		do {
			$values = $this->requestLargeJson('stable/economic-calendar', [
				'from' => $paginator->getFrom()->format('Y-m-d'),
				'to' => $paginator->getTo()->format('Y-m-d'),
			]);
			$lastStringDate = null;
			$count = 0;

			$url = $this->buildUrlWithoutApiKey('stable/economic-calendar', [
				'from' => $paginator->getFrom()->format('Y-m-d'),
				'to' => $paginator->getTo()->format('Y-m-d'),
			]);

			foreach ($values as $item) {
				$object = $this->map(EconomicCalendarItem::class, new EconomicCalendarItemMapper(), $item, $url);
				if ($object !== null) {
					$lastStringDate = substr($object->date, 0, 10);
					$count++;
					yield $object;
				}
			}
		} while ($paginator->next($count, $lastStringDate, $logger));
	}

	/**
	 * @see https://financialmodelingprep.com/stable/latest-financial-statements
	 * @param int<0, 100> $page
	 * @param int<1, 250> $limit
	 * @return iterable<int, LatestFinancialStatement>
	 */
	public function latestFinancialStatements(int $page = 0, int $limit = 250): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/latest-financial-statements', ['page' => $page, 'limit' => $limit]);

		foreach ($this->requestJson('stable/latest-financial-statements', ['page' => $page, 'limit' => $limit]) as $item) {
			$object = $this->map(LatestFinancialStatement::class, new LatestFinancialStatementMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/income-statement
	 * @param int<1, 1000> $limit
	 * @return iterable<int, IncomeStatement>
	 */
	public function incomeStatement(string $symbol, int $limit = 4, PeriodQuery|Period $period = PeriodQuery::FY): iterable
	{
		$url = $this->buildUrlWithoutApiKey(
			'stable/income-statement',
			['symbol' => $symbol, 'limit' => $limit, 'period' => $period->value],
		);

		$config = $this->createJsonTypeConfigForStatements();

		foreach ($this->requestJson('stable/income-statement', ['symbol' => $symbol, 'limit' => $limit, 'period' => $period->value]) as $item) {
			$object = $this->map(IncomeStatement::class, new IncomeStatementMapper(), $item, $url, config: $config);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/income-statement-bulk
	 * @return iterable<int, IncomeStatement>
	 */
	public function incomeStatementBulk(int $year, Period $period = Period::FY): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/income-statement-bulk', ['year' => $year, 'period' => $period->value]);

		$config = $this->createTypeConfigForStatements();
		foreach ($this->requestCsv('stable/income-statement-bulk', ['year' => $year, 'period' => $period->value]) as $item) {
			$object = $this->map(IncomeStatement::class, new IncomeStatementMapper(), $item, $url, true, $config);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/income-statement-ttm
	 * @param int<1, 1000>|null $limit
	 * @return iterable<int, IncomeStatement>
	 */
	public function incomeStatementTtm(string $symbol, ?int $limit = null): iterable
	{
		$query = ['symbol' => $symbol, 'limit' => $limit];
		$url = $this->buildUrlWithoutApiKey('stable/income-statement-ttm', $query);

		$config = $this->createJsonTypeConfigForStatements();

		foreach ($this->requestJson('stable/income-statement-ttm', $query) as $item) {
			$object = $this->map(IncomeStatement::class, new IncomeStatementMapper(), $item, $url, config: $config);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/cash-flow-statement
	 * @param int<1, 1000> $limit
	 * @return iterable<int, CashFlowStatement>
	 */
	public function cashFlowStatement(string $symbol, int $limit = 4, PeriodQuery|Period $period = PeriodQuery::FY): iterable
	{
		$url = $this->buildUrlWithoutApiKey(
			'stable/cash-flow-statement',
			['symbol' => $symbol, 'limit' => $limit, 'period' => $period->value],
		);

		$config = $this->createJsonTypeConfigForStatements();

		foreach ($this->requestJson('stable/cash-flow-statement', ['symbol' => $symbol, 'limit' => $limit, 'period' => $period->value]) as $item) {
			$object = $this->map(CashFlowStatement::class, new CashFlowStatementMapper(), $item, $url, config: $config);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/cash-flow-statement-bulk
	 * @return iterable<int, CashFlowStatement>
	 */
	public function cashFlowStatementBulk(int $year, Period $period = Period::FY): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/cash-flow-statement-bulk', ['year' => $year, 'period' => $period->value]);

		$config = $this->createTypeConfigForStatements();
		foreach ($this->requestCsv('stable/cash-flow-statement-bulk', ['year' => $year, 'period' => $period->value]) as $item) {
			$object = $this->map(CashFlowStatement::class, new CashFlowStatementMapper(), $item, $url, true, $config);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/cash-flow-statement-ttm
	 * @param int<1, 1000>|null $limit
	 * @return iterable<int, CashFlowStatement>
	 */
	public function cashFlowStatementTtm(string $symbol, ?int $limit = null): iterable
	{
		$query = ['symbol' => $symbol, 'limit' => $limit];
		$url = $this->buildUrlWithoutApiKey('stable/cash-flow-statement-ttm', $query);

		$config = $this->createJsonTypeConfigForStatements();

		foreach ($this->requestJson('stable/cash-flow-statement-ttm', $query) as $item) {
			$object = $this->map(CashFlowStatement::class, new CashFlowStatementMapper(), $item, $url, config: $config);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/api/v3/income-statement-growth/{symbol}
	 * @return iterable<int, IncomeStatementGrowth>
	 */
	public function incomeStatementGrowth(string $symbol, int|null $limit = null, ?PeriodQuery $period = null): iterable
	{
		$params = ['symbol' => $symbol];
		if ($limit !== null) {
			$params['limit'] = $limit;
		}
		if ($period !== null) {
			$params['period'] = $period->value;
		}

		$url = $this->buildUrlWithoutApiKey('api/v3/income-statement-growth/' . $symbol, $params);

		foreach ($this->requestJson('api/v3/income-statement-growth/' . $symbol, $params) as $item) {
			$object = $this->map(IncomeStatementGrowth::class, new IncomeStatementGrowthMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/api/v3/balance-sheet-statement-growth/{symbol}
	 * @return iterable<int, BalanceSheetStatementGrowth>
	 */
	public function balanceSheetStatementGrowth(string $symbol, int|null $limit = null, ?PeriodQuery $period = null): iterable
	{
		$params = ['symbol' => $symbol];
		if ($limit !== null) {
			$params['limit'] = $limit;
		}
		if ($period !== null) {
			$params['period'] = $period->value;
		}

		$url = $this->buildUrlWithoutApiKey('api/v3/balance-sheet-statement-growth/' . $symbol, $params);

		foreach ($this->requestJson('api/v3/balance-sheet-statement-growth/' . $symbol, $params) as $item) {
			$object = $this->map(BalanceSheetStatementGrowth::class, new BalanceSheetStatementGrowthMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/api/v3/cash-flow-statement-growth/{symbol}
	 * @return iterable<int, CashFlowStatementGrowth>
	 */
	public function cashFlowStatementGrowth(string $symbol, int|null $limit = null, ?PeriodQuery $period = null): iterable
	{
		$params = ['symbol' => $symbol];
		if ($limit !== null) {
			$params['limit'] = $limit;
		}
		if ($period !== null) {
			$params['period'] = $period->value;
		}

		$url = $this->buildUrlWithoutApiKey('api/v3/cash-flow-statement-growth/' . $symbol, $params);

		foreach ($this->requestJson('api/v3/cash-flow-statement-growth/' . $symbol, $params) as $item) {
			$object = $this->map(CashFlowStatementGrowth::class, new CashFlowStatementGrowthMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/income-statement-growth-bulk
	 * @return iterable<int, IncomeStatementGrowthBulk>
	 */
	public function incomeStatementGrowthBulk(int $year, Period $period): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/income-statement-growth-bulk', ['year' => $year, 'period' => $period->value]);

		foreach ($this->requestCsv('stable/income-statement-growth-bulk', ['year' => $year, 'period' => $period->value]) as $item) {
			if (isset($item['fiscalYear'])) {
				$item['calendarYear'] = $item['fiscalYear'];
			}

			// Remove keys not in the payload
			unset(
				$item['fiscalYear'],
				$item['reportedCurrency'],
				$item['growthEBIT'],
				$item['growthNonOperatingIncomeExcludingInterest'],
				$item['growthNetInterestIncome'],
				$item['growthTotalOtherIncomeExpensesNet'],
				$item['growthNetIncomeFromContinuingOperations'],
				$item['growthOtherAdjustmentsToNetIncome'],
				$item['growthNetIncomeDeductions']
			);

			$object = $this->map(IncomeStatementGrowthBulk::class, new IncomeStatementGrowthBulkMapper(), $item, $url, true);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/balance-sheet-statement-growth-bulk
	 * @return iterable<int, BalanceSheetStatementGrowthBulk>
	 */
	public function balanceSheetStatementGrowthBulk(int $year, Period $period): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/balance-sheet-statement-growth-bulk', ['year' => $year, 'period' => $period->value]);

		foreach ($this->requestCsv('stable/balance-sheet-statement-growth-bulk', ['year' => $year, 'period' => $period->value]) as $item) {
			if (isset($item['fiscalYear'])) {
				$item['calendarYear'] = $item['fiscalYear'];
			}

			// Remove keys not in the payload
			unset(
				$item['fiscalYear'],
				$item['reportedCurrency'],
				$item['growthPreferredStock'],
				$item['growthMinorityInterest'],
				$item['growthTotalEquity'],
				$item['growthAccountsReceivables'],
				$item['growthOtherReceivables'],
				$item['growthPrepaids'],
				$item['growthTotalPayables'],
				$item['growthOtherPayables'],
				$item['growthAccruedExpenses'],
				$item['growthCapitalLeaseObligationsCurrent'],
				$item['growthAdditionalPaidInCapital'],
				$item['growthTreasuryStock']
			);

			$object = $this->map(BalanceSheetStatementGrowthBulk::class, new BalanceSheetStatementGrowthBulkMapper(), $item, $url, true);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/cash-flow-statement-growth-bulk
	 * @return iterable<int, CashFlowStatementGrowthBulk>
	 */
	public function cashFlowStatementGrowthBulk(int $year, Period $period): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/cash-flow-statement-growth-bulk', ['year' => $year, 'period' => $period->value]);

		foreach ($this->requestCsv('stable/cash-flow-statement-growth-bulk', ['year' => $year, 'period' => $period->value]) as $item) {
			if (isset($item['fiscalYear'])) {
				$item['calendarYear'] = $item['fiscalYear'];
			}

			// Remove keys not in the payload
			unset(
				$item['fiscalYear'],
				$item['reportedCurrency'],
				$item['growthNetDebtIssuance'],
				$item['growthLongTermNetDebtIssuance'],
				$item['growthShortTermNetDebtIssuance'],
				$item['growthNetStockIssuance'],
				$item['growthPreferredDividendsPaid'],
				$item['growthIncomeTaxesPaid'],
				$item['growthInterestPaid']
			);

			$object = $this->map(CashFlowStatementGrowthBulk::class, new CashFlowStatementGrowthBulkMapper(), $item, $url, true);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/financial-growth
	 * @param int<1, 1000>|null $limit
	 * @return iterable<int, FinancialGrowth>
	 */
	public function financialGrowth(string $symbol, ?int $limit = null, ?PeriodQuery $period = null): iterable
	{
		$query = ['symbol' => $symbol, 'limit' => $limit, 'period' => $period?->value];
		$url = $this->buildUrlWithoutApiKey('stable/financial-growth', $query);

		foreach ($this->requestJson('stable/financial-growth', $query) as $item) {
			$object = $this->map(FinancialGrowth::class, new FinancialGrowthMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/revenue-product-segmentation
	 * @return iterable<int, RevenueProductSegmentation>
	 */
	public function revenueProductSegmentation(string $symbol, PeriodQuery $period = PeriodQuery::Annual): iterable
	{
		$query = ['symbol' => $symbol, 'period' => $period->value];
		$url = $this->buildUrlWithoutApiKey('stable/revenue-product-segmentation', $query);

		foreach ($this->requestJson('stable/revenue-product-segmentation', $query) as $item) {
			$object = $this->map(RevenueProductSegmentation::class, new RevenueProductSegmentationMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/revenue-geographic-segmentation
	 * @return iterable<int, RevenueGeographicSegmentation>
	 */
	public function revenueGeographicSegmentation(string $symbol, PeriodQuery $period = PeriodQuery::Annual): iterable
	{
		$query = ['symbol' => $symbol, 'period' => $period->value];
		$url = $this->buildUrlWithoutApiKey('stable/revenue-geographic-segmentation', $query);

		foreach ($this->requestJson('stable/revenue-geographic-segmentation', $query) as $item) {
			$object = $this->map(RevenueGeographicSegmentation::class, new RevenueGeographicSegmentationMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/eod-bulk
	 * @return iterable<int, EodQuote>
	 */
	public function eodBulkQuotes(DateTimeImmutable $date): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/eod-bulk', ['date' => $date->format('Y-m-d')]);

		foreach ($this->requestCsv('stable/eod-bulk', ['date' => $date->format('Y-m-d')]) as $item) {
			$object = $this->map(EodQuote::class, new EodQuoteMapper(), $item, $url, true);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/financial-statement-symbol-list
	 * @return iterable<int, FinancialStatementSymbol>
	 */
	public function financialStatementSymbolList(): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/financial-statement-symbol-list');

		foreach ($this->requestLargeJson('stable/financial-statement-symbol-list') as $item) {
			$object = $this->map(FinancialStatementSymbol::class, new FinancialStatementSymbolMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/batch-exchange-quote
	 * @return iterable<int, BatchExchangeQuote>
	 */
	public function batchExchangeQuote(string $exchange): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/batch-exchange-quote', ['exchange' => $exchange]);

		foreach ($this->requestLargeJson('stable/batch-exchange-quote', ['exchange' => $exchange]) as $item) {
			$object = $this->map(BatchExchangeQuote::class, new BatchExchangeQuoteMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/batch-exchange-quote
	 * @return iterable<int, BatchExchangeDetailedQuote>
	 */
	public function batchExchangeQuoteDetailed(string $exchange): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/batch-exchange-quote', ['exchange' => $exchange, 'short' => 'false']);

		foreach ($this->requestLargeJson('stable/batch-exchange-quote', ['exchange' => $exchange, 'short' => 'false']) as $item) {
			$object = $this->map(BatchExchangeDetailedQuote::class, new BatchExchangeDetailedQuoteMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/batch-forex-quotes
	 * @return iterable<int, BatchForexQuote>
	 */
	public function batchForexQuotes(): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/batch-forex-quotes');

		foreach ($this->requestJson('stable/batch-forex-quotes') as $item) {
			$object = $this->map(BatchForexQuote::class, new BatchForexQuoteMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/quote
	 */
	public function quote(string $symbol): ?Quote
	{
		$url = $this->buildUrlWithoutApiKey('stable/quote', ['symbol' => $symbol]);

		foreach ($this->requestJson('stable/quote', ['symbol' => $symbol]) as $item) {
			$object = $this->map(Quote::class, new QuoteMapper(), $item, $url);
			if ($object !== null) {
				return $object;
			}
		}

		return null;
	}

	/**
	 * @see https://financialmodelingprep.com/stable/batch-quote
	 * @param list<non-empty-string> $symbols
	 * @return iterable<int, Quote>
	 */
	public function batchQuote(array $symbols): iterable
	{
		foreach ($this->chunkSymbols($symbols) as $chunk) {
			$query = ['symbols' => implode(',', $chunk)];
			$url = $this->buildUrlWithoutApiKey('stable/batch-quote', $query);

			foreach ($this->requestJson('stable/batch-quote', $query) as $item) {
				$object = $this->map(Quote::class, new QuoteMapper(), $item, $url);
				if ($object !== null) {
					yield $object;
				}
			}
		}
	}

	/**
	 * Ranges exceeding the API limit of 5000 records per request are fetched in multiple requests automatically.
	 *
	 * @see https://financialmodelingprep.com/stable/historical-price-eod/full
	 * @return iterable<int, HistoricalPriceEod>
	 */
	public function historicalPriceEod(string $symbol, DateTimeImmutable $from, DateTimeImmutable $to): iterable
	{
		$currentTo = $to;

		while (true) {
			$query = [
				'symbol' => $symbol,
				'from' => $from->format('Y-m-d'),
				'to' => $currentTo->format('Y-m-d'),
			];
			$url = $this->buildUrlWithoutApiKey('stable/historical-price-eod/full', $query);

			$recordCount = 0;
			$oldestDate = null;

			foreach ($this->requestLargeJson('stable/historical-price-eod/full', $query) as $item) {
				$recordCount++;

				$object = $this->map(HistoricalPriceEod::class, new HistoricalPriceEodMapper(), $item, $url);
				if ($object !== null) {
					if ($oldestDate === null || $object->date < $oldestDate) {
						$oldestDate = $object->date;
					}

					yield $object;
				}
			}

			if ($recordCount < self::MaxHistoricalPriceEodRecordsPerRequest || $oldestDate === null) {
				return;
			}

			$nextTo = (new DateTimeImmutable($oldestDate))->sub(new DateInterval('P1D'));
			if ($nextTo >= $currentTo || $nextTo < $from) {
				return;
			}

			$currentTo = $nextTo;
		}
	}

	/**
	 * Ranges exceeding the API limit of 5000 records per request are fetched in multiple requests automatically.
	 *
	 * @see https://financialmodelingprep.com/stable/historical-price-eod/non-split-adjusted
	 * @return iterable<int, HistoricalPriceEodNonSplitAdjusted>
	 */
	public function historicalPriceEodNonSplitAdjusted(string $symbol, DateTimeImmutable $from, DateTimeImmutable $to): iterable
	{
		$currentTo = $to;

		while (true) {
			$query = [
				'symbol' => $symbol,
				'from' => $from->format('Y-m-d'),
				'to' => $currentTo->format('Y-m-d'),
			];
			$url = $this->buildUrlWithoutApiKey('stable/historical-price-eod/non-split-adjusted', $query);

			$recordCount = 0;
			$oldestDate = null;

			foreach ($this->requestLargeJson('stable/historical-price-eod/non-split-adjusted', $query) as $item) {
				$recordCount++;

				$object = $this->map(HistoricalPriceEodNonSplitAdjusted::class, new HistoricalPriceEodNonSplitAdjustedMapper(), $item, $url);
				if ($object !== null) {
					if ($oldestDate === null || $object->date < $oldestDate) {
						$oldestDate = $object->date;
					}

					yield $object;
				}
			}

			if ($recordCount < self::MaxHistoricalPriceEodRecordsPerRequest || $oldestDate === null) {
				return;
			}

			$nextTo = (new DateTimeImmutable($oldestDate))->sub(new DateInterval('P1D'));
			if ($nextTo >= $currentTo || $nextTo < $from) {
				return;
			}

			$currentTo = $nextTo;
		}
	}

	/**
	 * Ranges exceeding the API limit of 5000 records per request are fetched in multiple requests automatically.
	 *
	 * @see https://financialmodelingprep.com/stable/historical-price-eod/light
	 * @return iterable<int, HistoricalPriceEodLight>
	 */
	public function historicalPriceEodLight(string $symbol, DateTimeImmutable $from, DateTimeImmutable $to): iterable
	{
		$currentTo = $to;

		while (true) {
			$query = [
				'symbol' => $symbol,
				'from' => $from->format('Y-m-d'),
				'to' => $currentTo->format('Y-m-d'),
			];
			$url = $this->buildUrlWithoutApiKey('stable/historical-price-eod/light', $query);

			$recordCount = 0;
			$oldestDate = null;

			foreach ($this->requestLargeJson('stable/historical-price-eod/light', $query) as $item) {
				$recordCount++;

				$object = $this->map(HistoricalPriceEodLight::class, new HistoricalPriceEodLightMapper(), $item, $url);
				if ($object !== null) {
					if ($oldestDate === null || $object->date < $oldestDate) {
						$oldestDate = $object->date;
					}

					yield $object;
				}
			}

			if ($recordCount < self::MaxHistoricalPriceEodRecordsPerRequest || $oldestDate === null) {
				return;
			}

			$nextTo = (new DateTimeImmutable($oldestDate))->sub(new DateInterval('P1D'));
			if ($nextTo >= $currentTo || $nextTo < $from) {
				return;
			}

			$currentTo = $nextTo;
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/historical-chart
	 * @return iterable<int, HistoricalChart>
	 */
	public function historicalChart(string $symbol, TimeInterval $interval, DateTimeImmutable $from, DateTimeImmutable $to): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/historical-chart/' . $interval->value, [
			'symbol' => $symbol,
			'from' => $from->format('Y-m-d'),
			'to' => $to->format('Y-m-d'),
		]);

		foreach ($this->requestJson('stable/historical-chart/' . $interval->value, [
			'symbol' => $symbol,
			'from' => $from->format('Y-m-d'),
			'to' => $to->format('Y-m-d'),
		]) as $item) {
			$object = $this->map(HistoricalChart::class, new HistoricalChartMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * Ranges exceeding the API limit of 5000 records per request are fetched in multiple requests automatically.
	 *
	 * @see https://financialmodelingprep.com/stable/historical-market-capitalization
	 * @return iterable<int, MarketCapitalization>
	 */
	public function historicalMarketCapitalization(string $symbol, DateTimeImmutable $from, DateTimeImmutable $to): iterable
	{
		$currentTo = $to;

		while (true) {
			$query = [
				'symbol' => $symbol,
				'from' => $from->format('Y-m-d'),
				'to' => $currentTo->format('Y-m-d'),
			];
			$url = $this->buildUrlWithoutApiKey('stable/historical-market-capitalization', $query);

			$recordCount = 0;
			$oldestDate = null;

			foreach ($this->requestLargeJson('stable/historical-market-capitalization', $query) as $item) {
				$recordCount++;

				$object = $this->map(MarketCapitalization::class, new MarketCapitalizationMapper(), $item, $url);
				if ($object !== null) {
					if ($oldestDate === null || $object->date < $oldestDate) {
						$oldestDate = $object->date;
					}

					yield $object;
				}
			}

			if ($recordCount < self::MaxHistoricalMarketCapitalizationRecordsPerRequest || $oldestDate === null) {
				return;
			}

			$nextTo = (new DateTimeImmutable($oldestDate))->sub(new DateInterval('P1D'));
			if ($nextTo >= $currentTo || $nextTo < $from) {
				return;
			}

			$currentTo = $nextTo;
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/market-capitalization-batch
	 * @param list<non-empty-string> $symbols
	 * @return iterable<int, MarketCapitalization>
	 */
	public function marketCapitalizationBatch(array $symbols): iterable
	{
		foreach ($this->chunkSymbols($symbols) as $chunk) {
			$query = ['symbols' => implode(',', $chunk)];
			$url = $this->buildUrlWithoutApiKey('stable/market-capitalization-batch', $query);

			foreach ($this->requestJson('stable/market-capitalization-batch', $query) as $item) {
				$object = $this->map(MarketCapitalization::class, new MarketCapitalizationMapper(), $item, $url);
				if ($object !== null) {
					yield $object;
				}
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/key-metrics
	 * @return iterable<int, KeyMetrics>
	 */
	public function keyMetrics(string $symbol, int $limit = 80, PeriodQuery $period = PeriodQuery::Annual): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/key-metrics', [
			'symbol' => $symbol,
			'limit' => $limit,
			'period' => $period->value,
		]);

		foreach ($this->requestJson('stable/key-metrics', [
			'symbol' => $symbol,
			'limit' => $limit,
			'period' => $period->value,
		]) as $item) {
			$object = $this->map(KeyMetrics::class, new KeyMetricsMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/key-metrics-ttm
	 * @return iterable<int, KeyMetricsTtm>
	 */
	public function keyMetricsTtm(string $symbol): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/key-metrics-ttm', ['symbol' => $symbol]);

		foreach ($this->requestJson('stable/key-metrics-ttm', ['symbol' => $symbol]) as $item) {
			$item = $this->removeTtmSuffix($item);
			$object = $this->map(KeyMetricsTtm::class, new KeyMetricsTtmMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/key-metrics-ttm-bulk
	 * @return iterable<int, KeyMetricsTtm>
	 */
	public function keyMetricsTtmBulk(): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/key-metrics-ttm-bulk');

		foreach ($this->requestCsv('stable/key-metrics-ttm-bulk') as $item) {
			$item = $this->removeTtmSuffix($item);
			$object = $this->map(KeyMetricsTtm::class, new KeyMetricsTtmMapper(), $item, $url, true);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/ratios
	 * @return iterable<int, Ratios>
	 */
	public function ratios(string $symbol, int $limit = 80, PeriodQuery $period = PeriodQuery::Annual): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/ratios', [
			'symbol' => $symbol,
			'limit' => $limit,
			'period' => $period->value,
		]);

		foreach ($this->requestJson('stable/ratios', [
			'symbol' => $symbol,
			'limit' => $limit,
			'period' => $period->value,
		]) as $item) {
			$object = $this->map(Ratios::class, new RatiosMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/ratios-ttm
	 * @return iterable<int, RatiosTtm>
	 */
	public function ratiosTtm(string $symbol): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/ratios-ttm', ['symbol' => $symbol]);

		foreach ($this->requestJson('stable/ratios-ttm', ['symbol' => $symbol]) as $item) {
			$item = $this->removeTtmSuffix($item);
			$object = $this->map(RatiosTtm::class, new RatiosTtmMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/ratios-ttm-bulk
	 * @return iterable<int, RatiosTtm>
	 */
	public function ratiosTtmBulk(): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/ratios-ttm-bulk');

		foreach ($this->requestCsv('stable/ratios-ttm-bulk') as $item) {
			$item = $this->removeTtmSuffix($item);
			$object = $this->map(RatiosTtm::class, new RatiosTtmMapper(), $item, $url, true);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/financial-scores
	 * @return iterable<int, Scores>
	 */
	public function financialScores(string $symbol): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/financial-scores', ['symbol' => $symbol]);

		foreach ($this->requestJson('stable/financial-scores', ['symbol' => $symbol]) as $item) {
			$object = $this->map(Scores::class, new ScoresMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/scores-bulk
	 * @return iterable<int, Scores>
	 */
	public function scoresBulk(): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/scores-bulk');

		foreach ($this->requestCsv('stable/scores-bulk') as $item) {
			$object = $this->map(Scores::class, new ScoresMapper(), $item, $url, true);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/rating-bulk
	 * @return iterable<int, Rating>
	 */
	public function ratingBulk(): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/rating-bulk');

		foreach ($this->requestCsv('stable/rating-bulk') as $item) {
			$object = $this->map(Rating::class, new RatingMapper(), $item, $url, true);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/peers-bulk
	 * @return iterable<int, PeersBulk>
	 */
	public function peersBulk(): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/peers-bulk');

		foreach ($this->requestCsv('stable/peers-bulk') as $item) {
			// the list occasionally contains empty items, e.g. "GNTX,,DORM" or ",BACA"
			$item['peers'] = array_values(array_filter(
				array_map(trim(...), explode(',', $item['peers'])),
				static fn (string $peer): bool => $peer !== '',
			));

			$object = $this->map(PeersBulk::class, new PeersBulkMapper(), $item, $url, true);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/price-target-consensus
	 */
	public function priceTargetConsensus(string $symbol): ?PriceTargetConsensus
	{
		$url = $this->buildUrlWithoutApiKey('stable/price-target-consensus', ['symbol' => $symbol]);

		foreach ($this->requestJson('stable/price-target-consensus', ['symbol' => $symbol]) as $item) {
			$object = $this->map(PriceTargetConsensus::class, new PriceTargetConsensusMapper(), $item, $url);
			if ($object !== null) {
				return $object;
			}
		}

		return null;
	}

	/**
	 * @see https://financialmodelingprep.com/stable/price-target-summary
	 */
	public function priceTargetSummary(string $symbol): ?PriceTargetSummary
	{
		$url = $this->buildUrlWithoutApiKey('stable/price-target-summary', ['symbol' => $symbol]);

		foreach ($this->requestJson('stable/price-target-summary', ['symbol' => $symbol]) as $item) {
			$object = $this->map(PriceTargetSummary::class, new PriceTargetSummaryMapper(), $item, $url);
			if ($object !== null) {
				return $object;
			}
		}

		return null;
	}

	/**
	 * @see https://financialmodelingprep.com/stable/price-target-summary-bulk
	 * @return iterable<int, PriceTargetSummary>
	 */
	public function priceTargetSummaryBulk(): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/price-target-summary-bulk');

		foreach ($this->requestCsv('stable/price-target-summary-bulk') as $item) {
			$object = $this->map(PriceTargetSummary::class, new PriceTargetSummaryMapper(), $item, $url, true);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/price-target-news
	 * @param int<0, max> $page
	 * @param int<1, 100>|null $limit
	 * @return iterable<int, PriceTargetNews>
	 */
	public function priceTargetNews(string $symbol, int $page = 0, ?int $limit = null): iterable
	{
		$query = ['symbol' => $symbol, 'page' => $page, 'limit' => $limit];
		$url = $this->buildUrlWithoutApiKey('stable/price-target-news', $query);

		foreach ($this->requestJson('stable/price-target-news', $query) as $item) {
			$object = $this->map(PriceTargetNews::class, new PriceTargetNewsMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/price-target-latest-news
	 * @param int<0, 100> $page
	 * @param int<1, 1000>|null $limit
	 * @return iterable<int, PriceTargetNews>
	 */
	public function priceTargetLatestNews(int $page = 0, ?int $limit = null): iterable
	{
		$query = ['page' => $page, 'limit' => $limit];
		$url = $this->buildUrlWithoutApiKey('stable/price-target-latest-news', $query);

		foreach ($this->requestJson('stable/price-target-latest-news', $query) as $item) {
			$object = $this->map(PriceTargetNews::class, new PriceTargetNewsMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/discounted-cash-flow
	 */
	public function discountedCashFlow(string $symbol): ?DiscountedCashFlow
	{
		$url = $this->buildUrlWithoutApiKey('stable/discounted-cash-flow', ['symbol' => $symbol]);

		foreach ($this->requestJson('stable/discounted-cash-flow', ['symbol' => $symbol]) as $item) {
			$object = $this->map(DiscountedCashFlow::class, new DiscountedCashFlowMapper(), $item, $url);
			if ($object !== null) {
				return $object;
			}
		}

		return null;
	}

	/**
	 * @see https://financialmodelingprep.com/stable/dcf-bulk
	 * @return iterable<int, DiscountedCashFlow>
	 */
	public function discountedCashFlowBulk(): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/dcf-bulk');

		foreach ($this->requestCsv('stable/dcf-bulk') as $item) {
			$object = $this->map(DiscountedCashFlow::class, new DiscountedCashFlowMapper(), $item, $url, true);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/grades-consensus
	 */
	public function gradesConsensus(string $symbol): ?GradesConsensus
	{
		$url = $this->buildUrlWithoutApiKey('stable/grades-consensus', ['symbol' => $symbol]);

		foreach ($this->requestJson('stable/grades-consensus', ['symbol' => $symbol]) as $item) {
			$object = $this->map(GradesConsensus::class, new GradesConsensusMapper(), $item, $url);
			if ($object !== null) {
				return $object;
			}
		}

		return null;
	}

	/**
	 * @see https://financialmodelingprep.com/stable/upgrades-downgrades-consensus-bulk
	 * @return iterable<int, GradesConsensus>
	 */
	public function gradesConsensusBulk(): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/upgrades-downgrades-consensus-bulk');

		foreach ($this->requestCsv('stable/upgrades-downgrades-consensus-bulk') as $item) {
			$object = $this->map(GradesConsensus::class, new GradesConsensusMapper(), $item, $url, true);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/grades
	 * @param int<1, 1000>|null $limit
	 * @return iterable<int, Grade>
	 */
	public function grades(string $symbol, ?int $limit = null): iterable
	{
		$query = ['symbol' => $symbol, 'limit' => $limit];
		$url = $this->buildUrlWithoutApiKey('stable/grades', $query);

		foreach ($this->requestJson('stable/grades', $query) as $item) {
			$object = $this->map(Grade::class, new GradeMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/grades-historical
	 * @param int<1, 1000>|null $limit
	 * @return iterable<int, GradesHistorical>
	 */
	public function gradesHistorical(string $symbol, ?int $limit = null): iterable
	{
		$query = ['symbol' => $symbol, 'limit' => $limit];
		$url = $this->buildUrlWithoutApiKey('stable/grades-historical', $query);

		foreach ($this->requestJson('stable/grades-historical', $query) as $item) {
			$object = $this->map(GradesHistorical::class, new GradesHistoricalMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/grades-news
	 * @param int<0, max> $page
	 * @param int<1, 100>|null $limit
	 * @return iterable<int, GradeNews>
	 */
	public function gradesNews(string $symbol, int $page = 0, ?int $limit = null): iterable
	{
		$query = ['symbol' => $symbol, 'page' => $page, 'limit' => $limit];
		$url = $this->buildUrlWithoutApiKey('stable/grades-news', $query);

		foreach ($this->requestJson('stable/grades-news', $query) as $item) {
			$object = $this->map(GradeNews::class, new GradeNewsMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/grades-latest-news
	 * @param int<0, 100> $page
	 * @param int<1, 1000>|null $limit
	 * @return iterable<int, GradeNews>
	 */
	public function gradesLatestNews(int $page = 0, ?int $limit = null): iterable
	{
		$query = ['page' => $page, 'limit' => $limit];
		$url = $this->buildUrlWithoutApiKey('stable/grades-latest-news', $query);

		foreach ($this->requestJson('stable/grades-latest-news', $query) as $item) {
			$object = $this->map(GradeNews::class, new GradeNewsMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/insider-trading/search
	 * @param int<0, max> $page
	 * @param int<1, 1000>|null $limit
	 * @return iterable<int, InsiderTrade>
	 */
	public function insiderTrades(string $symbol, int $page = 0, ?int $limit = null): iterable
	{
		$query = ['symbol' => $symbol, 'page' => $page, 'limit' => $limit];
		$url = $this->buildUrlWithoutApiKey('stable/insider-trading/search', $query);

		foreach ($this->requestJson('stable/insider-trading/search', $query) as $item) {
			$object = $this->map(InsiderTrade::class, new InsiderTradeMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/insider-trading/statistics
	 * @return iterable<int, InsiderTradeStatistics>
	 */
	public function insiderTradeStatistics(string $symbol): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/insider-trading/statistics', ['symbol' => $symbol]);

		foreach ($this->requestJson('stable/insider-trading/statistics', ['symbol' => $symbol]) as $item) {
			$object = $this->map(InsiderTradeStatistics::class, new InsiderTradeStatisticsMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/insider-trading/latest
	 * @param int<0, 100> $page
	 * @param int<1, 1000>|null $limit
	 * @return iterable<int, InsiderTrade>
	 */
	public function insiderTradesLatest(int $page = 0, ?int $limit = null, ?DateTimeImmutable $from = null): iterable
	{
		$query = ['date' => $from?->format('Y-m-d'), 'page' => $page, 'limit' => $limit];
		$url = $this->buildUrlWithoutApiKey('stable/insider-trading/latest', $query);

		foreach ($this->requestJson('stable/insider-trading/latest', $query) as $item) {
			$object = $this->map(InsiderTrade::class, new InsiderTradeMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/senate-trades
	 * @param int<1, 1000>|null $limit
	 * @return iterable<int, SenateTrade>
	 */
	public function senateTrades(string $symbol, ?int $limit = null): iterable
	{
		$query = ['symbol' => $symbol, 'limit' => $limit];
		$url = $this->buildUrlWithoutApiKey('stable/senate-trades', $query);

		foreach ($this->requestJson('stable/senate-trades', $query) as $item) {
			$object = $this->map(SenateTrade::class, new SenateTradeMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/senate-latest
	 * @param int<0, 100> $page
	 * @param int<1, 250>|null $limit
	 * @return iterable<int, LatestSenateTrade>
	 */
	public function senateTradesLatest(int $page = 0, ?int $limit = null): iterable
	{
		$query = ['page' => $page, 'limit' => $limit];
		$url = $this->buildUrlWithoutApiKey('stable/senate-latest', $query);

		foreach ($this->requestJson('stable/senate-latest', $query) as $item) {
			$object = $this->map(LatestSenateTrade::class, new LatestSenateTradeMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/house-trades
	 * @param int<0, 100> $page
	 * @param int<1, 250>|null $limit
	 * @return iterable<int, HouseTrade>
	 */
	public function houseTrades(string $symbol, int $page = 0, ?int $limit = null): iterable
	{
		$query = ['symbol' => $symbol, 'page' => $page, 'limit' => $limit];
		$url = $this->buildUrlWithoutApiKey('stable/house-trades', $query);

		foreach ($this->requestJson('stable/house-trades', $query) as $item) {
			$object = $this->map(HouseTrade::class, new HouseTradeMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/house-latest
	 * @param int<0, 100> $page
	 * @param int<1, 250>|null $limit
	 * @return iterable<int, LatestHouseTrade>
	 */
	public function houseTradesLatest(int $page = 0, ?int $limit = null): iterable
	{
		$query = ['page' => $page, 'limit' => $limit];
		$url = $this->buildUrlWithoutApiKey('stable/house-latest', $query);

		foreach ($this->requestJson('stable/house-latest', $query) as $item) {
			$object = $this->map(LatestHouseTrade::class, new LatestHouseTradeMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/institutional-ownership/symbol-positions-summary
	 * @param int<1, 4> $quarter
	 */
	public function institutionalPositionsSummary(string $symbol, int $year, int $quarter): ?InstitutionalPositionsSummary
	{
		$query = ['symbol' => $symbol, 'year' => $year, 'quarter' => $quarter];
		$url = $this->buildUrlWithoutApiKey('stable/institutional-ownership/symbol-positions-summary', $query);

		foreach ($this->requestJson('stable/institutional-ownership/symbol-positions-summary', $query) as $item) {
			$object = $this->map(InstitutionalPositionsSummary::class, new InstitutionalPositionsSummaryMapper(), $item, $url);
			if ($object !== null) {
				return $object;
			}
		}

		return null;
	}

	/**
	 * @see https://financialmodelingprep.com/stable/institutional-ownership/extract-analytics/holder
	 * @param int<1, 4> $quarter
	 * @param int<0, max> $page
	 * @param int<1, 100>|null $limit
	 * @return iterable<int, InstitutionalHolder>
	 */
	public function institutionalHolders(string $symbol, int $year, int $quarter, int $page = 0, ?int $limit = null): iterable
	{
		$query = ['symbol' => $symbol, 'year' => $year, 'quarter' => $quarter, 'page' => $page, 'limit' => $limit];
		$url = $this->buildUrlWithoutApiKey('stable/institutional-ownership/extract-analytics/holder', $query);

		foreach ($this->requestJson('stable/institutional-ownership/extract-analytics/holder', $query) as $item) {
			$object = $this->map(InstitutionalHolder::class, new InstitutionalHolderMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/institutional-ownership/latest
	 * @param int<0, 100> $page
	 * @param int<1, 1000>|null $limit
	 * @return iterable<int, InstitutionalOwnershipFiling>
	 */
	public function institutionalOwnershipLatest(int $page = 0, ?int $limit = null): iterable
	{
		$query = ['page' => $page, 'limit' => $limit];
		$url = $this->buildUrlWithoutApiKey('stable/institutional-ownership/latest', $query);

		foreach ($this->requestJson('stable/institutional-ownership/latest', $query) as $item) {
			$object = $this->map(InstitutionalOwnershipFiling::class, new InstitutionalOwnershipFilingMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/earning-call-transcript-dates
	 * @return iterable<int, EarningCallTranscriptDate>
	 */
	public function earningCallTranscriptDates(string $symbol): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/earning-call-transcript-dates', ['symbol' => $symbol]);

		foreach ($this->requestJson('stable/earning-call-transcript-dates', ['symbol' => $symbol]) as $item) {
			$object = $this->map(EarningCallTranscriptDate::class, new EarningCallTranscriptDateMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/earning-call-transcript
	 * @param int<1, 4> $quarter
	 */
	public function earningCallTranscript(string $symbol, int $year, int $quarter): ?EarningCallTranscript
	{
		$query = ['symbol' => $symbol, 'year' => $year, 'quarter' => $quarter];
		$url = $this->buildUrlWithoutApiKey('stable/earning-call-transcript', $query);

		foreach ($this->requestJson('stable/earning-call-transcript', $query) as $item) {
			$object = $this->map(EarningCallTranscript::class, new EarningCallTranscriptMapper(), $item, $url);
			if ($object !== null) {
				return $object;
			}
		}

		return null;
	}

	/**
	 * @see https://financialmodelingprep.com/stable/earning-call-transcript-latest
	 * @param int<0, 100> $page
	 * @param int<1, 100>|null $limit
	 * @return iterable<int, LatestEarningCallTranscript>
	 */
	public function earningCallTranscriptLatest(int $page = 0, ?int $limit = null): iterable
	{
		$query = ['page' => $page, 'limit' => $limit];
		$url = $this->buildUrlWithoutApiKey('stable/earning-call-transcript-latest', $query);

		foreach ($this->requestJson('stable/earning-call-transcript-latest', $query) as $item) {
			$object = $this->map(LatestEarningCallTranscript::class, new LatestEarningCallTranscriptMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/etf-list
	 * @return iterable<int, Etf>
	 */
	public function etfList(): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/etf-list');

		foreach ($this->requestLargeJson('stable/etf-list') as $item) {
			$object = $this->map(Etf::class, new EtfMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/etf/info
	 */
	public function etfInfo(string $symbol): ?EtfInfo
	{
		$url = $this->buildUrlWithoutApiKey('stable/etf/info', ['symbol' => $symbol]);

		foreach ($this->requestJson('stable/etf/info', ['symbol' => $symbol]) as $item) {
			$object = $this->map(EtfInfo::class, new EtfInfoMapper(), $item, $url);
			if ($object !== null) {
				return $object;
			}
		}

		return null;
	}

	/**
	 * @see https://financialmodelingprep.com/stable/etf/holdings
	 * @return iterable<int, EtfHolding>
	 */
	public function etfHoldings(string $symbol): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/etf/holdings', ['symbol' => $symbol]);

		foreach ($this->requestLargeJson('stable/etf/holdings', ['symbol' => $symbol]) as $item) {
			$object = $this->map(EtfHolding::class, new EtfHoldingMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/etf-holder-bulk
	 * @return iterable<int, EtfHoldingBulk>
	 */
	public function etfHoldingsBulk(): iterable
	{
		for ($part = 0; $part < 100; $part++) {
			$response = $this->request('stable/etf-holder-bulk', ['part' => $part]);

			if ($response->getStatusCode() === 400) {
				return;
			}

			$url = $this->buildUrlWithoutApiKey('stable/etf-holder-bulk', ['part' => $part]);

			foreach ($this->processCsvResponse($response) as $item) {
				$object = $this->map(EtfHoldingBulk::class, new EtfHoldingBulkMapper(), $item, $url, true);
				if ($object !== null) {
					yield $object;
				}
			}
		}

		if ($part === 100) {
			throw new LogicException('Reached maximum number of parts for ETF holdings bulk request.');
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/etf/sector-weightings
	 * @return iterable<int, EtfSectorWeighting>
	 */
	public function etfSectorWeightings(string $symbol): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/etf/sector-weightings', ['symbol' => $symbol]);

		foreach ($this->requestJson('stable/etf/sector-weightings', ['symbol' => $symbol]) as $item) {
			$object = $this->map(EtfSectorWeighting::class, new EtfSectorWeightingMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @see https://financialmodelingprep.com/stable/etf/country-weightings
	 * @return iterable<int, EtfCountryWeighting>
	 */
	public function etfCountryWeightings(string $symbol): iterable
	{
		$url = $this->buildUrlWithoutApiKey('stable/etf/country-weightings', ['symbol' => $symbol]);

		foreach ($this->requestJson('stable/etf/country-weightings', ['symbol' => $symbol]) as $item) {
			$object = $this->map(EtfCountryWeighting::class, new EtfCountryWeightingMapper(), $item, $url);
			if ($object !== null) {
				yield $object;
			}
		}
	}

	/**
	 * @template T
	 * @param callable(int<0, max> $page): iterable<T> $callback
	 * @param int<0, max> $initialPage
	 * @param int<0, max>|null $maxPage Inclusive
	 * @param int<1, max>|null $maxPageGuard Safety guard to prevent infinite loops
	 * @param-immediately-invoked-callable $callback
	 * @return iterable<int, T>
	 */
	public function iteratePages(callable $callback, int $initialPage = 0, ?int $maxPage = null, ?int $maxPageGuard = null): iterable
	{
		$page = $initialPage;

		while (true) {
			$result = $callback($page);
			$isEmpty = true;

			foreach ($result as $item) {
				$isEmpty = false;
				yield $item;
			}

			if ($isEmpty) {
				break;
			}

			$page++;
			if ($maxPage !== null && $page > $maxPage) {
				break;
			}
			if ($maxPageGuard !== null && $page - $initialPage >= $maxPageGuard) {
				throw new LogicException(sprintf('Maximum page of %d reached', $page));
			}
		}
	}

	/**
	 * @template TRet of object
	 * @param class-string<TRet> $payload
	 * @param Type<TRet> $type
	 * @return TRet|null
	 */
	private function map(
		string $payload,
		Type $type,
		mixed $value,
		string $url,
		bool $isCsv = false,
		?TypeConfig $config = null,
	): ?object
	{
		$config ??= $isCsv ? $this->csvTypeConfig : $this->jsonTypeConfig;

		$result = $this->schemaProcessor->parse($value, $type, $config, true);
		if ($this->strictMode === true) {
			// notices, e.g. keys added by the API, are errors in strict mode
			$result = $result->withNoticesAsErrors();
		}

		if ($result instanceof Failure) {
			$exception = new Exception\UnexpectedResponseContentException(
				sprintf('%s: %s', $payload, TypeSchemaErrorFormatter::prettyString($result->withNoticesAsErrors(), '')),
				null,
				$url,
			);
			if ($this->strictMode === true) {
				throw $exception;
			}

			$this->invalidArgumentHandler?->handle($exception);
			return null;
		}

		if ($result->notices !== null) {
			$this->invalidArgumentHandler?->handle(new Exception\UnexpectedResponseContentException(
				sprintf('%s: %s', $payload, TypeSchemaErrorFormatter::prettyString($result->notices, '')),
				null,
				$url,
				noticesOnly: true,
			));
		}

		return $result->value;
	}

	private function createTypeConfigForStatements(): TypeConfig
	{
		return new TypeConfig(new ConfigurableConversionStrategy(
			new LenientStringConverter(),
			new RepresentableNumberConverter(new LenientAndEmptyNumberConverter(new LenientNumberConverter())),
			new LenientBoolConverter(),
			new LenientNullConverter(),
			new LenientArrayConverter(),
			new LenientObjectSupervisor(),
		), options: [
			SourceFormat::class => new SourceFormat('csv'),
		]);
	}

	/**
	 * The statement figures are money amounts, where a magnitude beyond a signed 64-bit integer is always a
	 * glitched row (see RepresentableNumberConverter) - unlike e.g. cryptocurrency supplies, which reach such
	 * magnitudes legitimately, so the guard must not live in the shared JSON config.
	 */
	private function createJsonTypeConfigForStatements(): TypeConfig
	{
		return new TypeConfig(new ConfigurableConversionStrategy(
			new StrictStringConverter(),
			new RepresentableNumberConverter(new JsonNumberConverter()),
			new StrictBoolConverter(),
			new LenientNullConverter(),
			new LenientArrayConverter(),
			new LenientObjectSupervisor(),
		), options: [
			SourceFormat::class => new SourceFormat('json'),
		]);
	}

	/**
	 * Decodes the whole response at once with json_decode. Meant for responses that stay below about 1 MB: per-symbol
	 * endpoints and pages of at most 1000 records. Larger responses go through requestLargeJson().
	 *
	 * @param array<string, scalar|null> $query
	 * @return iterable<array-key, mixed>
	 */
	private function requestJson(string $path, array $query = []): iterable
	{
		$response = $this->request($path, $query);

		FmpPromise::wait();

		yield from $this->smallResponseParser->parseJson($response);

		$response->cancel();
	}

	/**
	 * Streams the response item by item through JsonMachine. Meant for responses that can reach megabytes: whole-market
	 * lists, histories and pages of thousands of records, date-range feeds across all companies, ETF holdings. Its
	 * memory stays constant while json_decode needs 6 to 8 times the body size, at the cost of a parser about 8 times
	 * slower, which the download time hides. With builtInJsonParser the response is decoded at once like in requestJson().
	 *
	 * @param array<string, scalar|null> $query
	 * @return iterable<array-key, mixed>
	 */
	private function requestLargeJson(string $path, array $query = []): iterable
	{
		$response = $this->request($path, $query);

		FmpPromise::wait();

		if ($this->builtInJsonParser) {
			yield from $this->smallResponseParser->parseJson($response);
		} else {
			yield from $this->largeResponseParser->parseJson($this->httpClient, $response);
		}

		$response->cancel();
	}

	/**
	 * @param array<string, scalar|null> $query
	 * @return iterable<array<string, string>>
	 */
	private function requestCsv(string $path, array $query = []): iterable
	{
		$response = $this->request($path, $query);

		yield from $this->processCsvResponse($response);
	}

	/**
	 * @return iterable<array<string, string>>
	 */
	private function processCsvResponse(ResponseInterface $response): iterable
	{
		FmpPromise::wait();

		foreach ($this->largeResponseParser->parseCsv($this->httpClient, $response) as $item) {
			yield $item;
		}

		$response->cancel();
	}

	/**
	 * @param array<string, scalar|null> $query
	 */
	public function request(string $path, array $query = []): ResponseInterface
	{
		$query['apikey'] = $this->secret;

		return $this->httpClient->request('GET', 'https://financialmodelingprep.com/' . $path, [
			'query' => $query,
		]);
	}

	/**
	 * @param array<string, scalar|null> $query
	 */
	private function buildUrlWithoutApiKey(string $path, array $query = []): string
	{
		$url = 'https://financialmodelingprep.com/' . $path;

		if ($query) {
			if (str_contains($path, '?')) {
				$url .= '&' . http_build_query($query);
			} else {
				$url .= '?' . http_build_query($query);
			}
		}

		return $url;
	}

	/**
	 * Splits a list of symbols into chunks a single batch request can carry.
	 *
	 * @param list<non-empty-string> $symbols
	 * @return iterable<int, non-empty-list<non-empty-string>>
	 */
	private function chunkSymbols(array $symbols): iterable
	{
		$chunk = [];
		$queryLength = 0;

		foreach ($symbols as $symbol) {
			// the comma separating the symbols is sent as %2C
			$symbolLength = strlen(rawurlencode($symbol)) + 3;

			if ($chunk !== [] && (count($chunk) === self::MaxBatchSymbolsPerRequest || $queryLength + $symbolLength > self::MaxBatchSymbolsQueryLength)) {
				yield $chunk;

				$chunk = [];
				$queryLength = 0;
			}

			$chunk[] = $symbol;
			$queryLength += $symbolLength;
		}

		if ($chunk !== []) {
			yield $chunk;
		}
	}

	private function removeTtmSuffix(mixed $item): mixed
	{
		if (!is_array($item)) {
			return $item;
		}

		$ret = [];
		foreach ($item as $key => $value) {
			if (is_string($key) && str_ends_with($key, 'TTM')) {
				$key = substr($key, 0, -3);
			}

			$ret[$key] = $value;
		}
		return $ret;
	}

}
