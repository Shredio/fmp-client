# FMP Client API Endpoints Overview

This document provides a comprehensive overview of all available endpoints (methods) in the FMP Client library. Each endpoint is described with its purpose and return values.

The **Availability** line of each endpoint is based on the regional flag of the endpoint in the [FMP docs](https://site.financialmodelingprep.com/developer/docs) and, for the endpoints flagged as US only, on requests against the API. The docs speak of "US-based companies", but it is the listing of the symbol that decides, not the country the company is based in: `SAP` (the ADR on NYSE) returns data while `SAP.DE` does not, and Apple requested as `APC.DE` (XETRA) returns nothing. US-listed means listed on NYSE, NASDAQ, AMEX or CBOE (the last one lists ETFs almost exclusively); symbols traded over the counter (OTC) are covered only sporadically, for example 6 of the 50 largest foreign companies on OTC had a price target and 9 a 13F summary on 2026-10-05. A worldwide endpoint still returns no data for a symbol FMP does not cover.

## Table of Contents

- [Exchange and Market Information](#exchange-and-market-information)
- [Stock and Asset Lists](#stock-and-asset-lists)
- [Company Information](#company-information)
- [Financial Statements](#financial-statements)
- [Financial Statement Growth](#financial-statement-growth)
- [Revenue Segmentation](#revenue-segmentation)
- [Event Calendars](#event-calendars)
- [Market Data and Quotes](#market-data-and-quotes)
- [Financial Metrics and Ratios](#financial-metrics-and-ratios)
- [Valuation and Analyst Sentiment](#valuation-and-analyst-sentiment)
- [Ownership and Insider Activity](#ownership-and-insider-activity)
- [Earning Call Transcripts](#earning-call-transcripts)
- [ETFs and Funds](#etfs-and-funds)

---

## Exchange and Market Information

### `availableExchanges()`

**Purpose:** Retrieve a list of all available exchanges in the FMP system.

**Availability:** Worldwide

**Parameters:** None

**Return Values:** `iterable<AvailableExchange>`
- `name` - Exchange name
- `stockExchangeHours` - Exchange trading hours

**API endpoint:** `https://financialmodelingprep.com/stable/available-exchanges`

---

### `allExchangeMarketHours()`

**Purpose:** Retrieve trading hours for all exchanges.

**Availability:** Worldwide

**Parameters:** None

**Return Values:** `iterable<ExchangeMarketHours>`
- `stockExchange` - Exchange name
- `stockMarketHours` - Trading hours information
- `isTheStockMarketOpen` - Indicates if the exchange is open
- `isTheEuronextMarketOpen` - Euronext market status
- `isTheForexMarketOpen` - Forex market status
- `isTheCryptoMarketOpen` - Crypto market status

**API endpoint:** `https://financialmodelingprep.com/stable/all-exchange-market-hours`

---

### `holidaysByExchange(string $exchange, ?DateTimeImmutable $from = null, ?DateTimeImmutable $to = null)`

**Purpose:** Retrieve market holidays and early-close days for a specific exchange, ordered from the newest to the oldest.

**Availability:** Worldwide

**Parameters:**
- `$exchange` - Exchange code (e.g. `NASDAQ`)
- `$from` - Start of the range, **exclusive** (a holiday on `$from` itself is not returned); the API defaults it to a year before today
- `$to` - End of the range, inclusive; the API defaults it to today, so without it no upcoming holiday is returned

**Return Values:** `iterable<HolidayByExchange>`
- `exchange` - Exchange code
- `date` - Holiday date (Y-m-d)
- `name` - Holiday name
- `isClosed` - Whether the market is closed for the whole day (`null` for early-close days)
- `adjOpenTime` - Adjusted opening time, or `null`
- `adjCloseTime` - Adjusted closing time for early-close days, or `null`
- `isFullyClosed` - Whether the market is fully closed (present only for early-close days, otherwise `null`)

**API endpoint:** `https://financialmodelingprep.com/stable/holidays-by-exchange`

---

### `marketRiskPremium()`

**Purpose:** Retrieve market risk premiums for various countries.

**Availability:** Not company specific

**Parameters:** None

**Return Values:** `iterable<MarketRiskPremium>`
- `country` - Country name
- `continent` - Continent
- `totalEquityRiskPremium` - Total equity risk premium
- `countryRiskPremium` - Country risk premium

**API endpoint:** `https://financialmodelingprep.com/stable/market-risk-premium`

---

### `treasuryRates()`

**Purpose:** Retrieve current US Treasury rates.

**Availability:** Not company specific

**Parameters:** None

**Return Values:** `iterable<TreasuryRate>`
- `date` - Date
- `month1` through `month120` - Interest rates for various maturities

**API endpoint:** `https://financialmodelingprep.com/stable/treasury-rates`

---

## Stock and Asset Lists

### `indexList()`

**Purpose:** Retrieve a list of all available indices (e.g., S&P 500, NASDAQ).

**Availability:** Not company specific

**Parameters:** None

**Return Values:** `iterable<Index>`
- `symbol` - Index symbol
- `name` - Index name
- `currency` - Currency
- `stockExchange` - Exchange
- `exchangeShortName` - Exchange short name

**API endpoint:** `https://financialmodelingprep.com/stable/index-list`

---

### `indexConstituents()`

**Purpose:** Retrieve the current constituents of the S&P 500, the Nasdaq 100 or the Dow Jones Industrial Average. The Nasdaq 100 returns 101 records, both share classes of Alphabet are members.

**Availability:** Not company specific

**Parameters:**
- `index` (StockIndex) - Index (`Sp500`, `Nasdaq`, `DowJones`)

**Return Values:** `iterable<IndexConstituent>`
- `symbol` - Ticker symbol
- `name` - Company name
- `sector` - Sector
- `subSector` - Industry
- `headQuarter` - City and state of the headquarters
- `dateFirstAdded` - Date the company was first added to the index, `null` when unknown
- `cik` - CIK identifier
- `founded` - Year or date the company was founded, the format is not uniform (for example `1976` or `1998-09-04`)

**API endpoint:** `https://financialmodelingprep.com/stable/sp500-constituent`, `https://financialmodelingprep.com/stable/nasdaq-constituent`, `https://financialmodelingprep.com/stable/dowjones-constituent`

---

### `historicalIndexConstituents()`

**Purpose:** Retrieve the companies added to and removed from the S&P 500, the Nasdaq 100 or the Dow Jones Industrial Average, ordered from the newest to the oldest change. The S&P 500 reaches back to 1957, the Nasdaq 100 to 1985 and the Dow Jones to 1994.

**Availability:** Not company specific

**Parameters:**
- `index` (StockIndex) - Index (`Sp500`, `Nasdaq`, `DowJones`)

**Return Values:** `iterable<HistoricalIndexConstituent>`
- `dateAdded` - Date of the change in words (for example "October 06, 2026")
- `addedSecurity` - Name of the added company, empty or `null` for a removal
- `removedTicker` - Ticker symbol of the removed company, empty for an addition
- `removedSecurity` - Name of the removed company, empty for an addition
- `date` - Date of the change in the `Y-m-d` format
- `symbol` - Ticker symbol of the added company, of the removed one for a removal
- `reason` - Reason of the change, may be empty
- `changeType` - Type of the change (`addition`, `removal`, `replacement`)
- `addedTicker` - Ticker symbol of the added company, empty for a removal

**API endpoint:** `https://financialmodelingprep.com/stable/historical-sp500-constituent`, `https://financialmodelingprep.com/stable/historical-nasdaq-constituent`, `https://financialmodelingprep.com/stable/historical-dowjones-constituent`

---

### `cryptocurrencyList()`

**Purpose:** Retrieve a list of all available cryptocurrencies.

**Availability:** Not company specific

**Parameters:** None

**Return Values:** `iterable<Cryptocurrency>`
- `symbol` - Cryptocurrency symbol
- `name` - Cryptocurrency name
- `currency` - Currency
- `stockExchange` - Exchange
- `exchangeShortName` - Exchange short name

**API endpoint:** `https://financialmodelingprep.com/stable/cryptocurrency-list`

---

### `stockList()`

**Purpose:** Retrieve a list of all available stocks.

**Availability:** Worldwide

**Parameters:** None

**Return Values:** `iterable<Stock>`
- `symbol` - Ticker symbol
- `name` - Company name
- `price` - Current price
- `exchange` - Exchange
- `exchangeShortName` - Exchange short name
- `type` - Instrument type

**API endpoint:** `https://financialmodelingprep.com/stable/stock-list`

---

### `activelyTradingList()`

**Purpose:** Retrieve a list of actively trading stocks.

**Availability:** Worldwide

**Parameters:** None

**Return Values:** `iterable<ActivelyTrading>`
- `symbol` - Ticker symbol
- `name` - Company name
- `price` - Current price
- `exchange` - Exchange
- `exchangeShortName` - Exchange short name
- `type` - Instrument type

**API endpoint:** `https://financialmodelingprep.com/stable/actively-trading-list`

---

### `symbolChangeList()`

**Purpose:** Retrieve a list of symbol changes (e.g., due to mergers or rebranding).

**Availability:** US-listed symbols, foreign listings appear only exceptionally

**Parameters:** None

**Return Values:** `iterable<SymbolChange>`
- `date` - Change date
- `name` - Company name
- `oldSymbol` - Old symbol
- `newSymbol` - New symbol

**API endpoint:** `https://financialmodelingprep.com/stable/symbol-change`

---

### `searchIsin()`

**Purpose:** Search for stocks by ISIN (International Securities Identification Number) code.

**Availability:** Worldwide

**Parameters:**
- `isin` (string) - ISIN code (e.g., "US0378331005")

**Return Values:** `iterable<IsinSearchResult>`
- `symbol` - Ticker symbol
- `name` - Company name
- `isin` - ISIN code
- `marketCap` - Market capitalization

**API endpoint:** `https://financialmodelingprep.com/stable/search-isin`

---

### `delistedCompanies()`

**Purpose:** Retrieve a list of delisted companies.

**Availability:** Worldwide. The FMP docs flag the endpoint as US only, but 154 of 400 records sampled on 2026-10-05 were delisted from exchanges outside the US

**Parameters:**
- `limit` (int, default: 100) - Maximum number of records
- `page` (int, default: 0) - Page number

**Return Values:** `iterable<DelistedCompany>`
- `symbol` - Company symbol
- `companyName` - Company name
- `exchange` - Exchange
- `ipoDate` - IPO date
- `delistedDate` - Delisting date

**API endpoint:** `https://financialmodelingprep.com/stable/delisted-companies`

---

### `financialStatementSymbolList()`

**Purpose:** Retrieve a list of symbols for which financial statements are available.

**Availability:** Worldwide

**Parameters:** None

**Return Values:** `iterable<FinancialStatementSymbol>`
- `symbol` - Ticker symbol

**API endpoint:** `https://financialmodelingprep.com/stable/financial-statement-symbol-list`

---

## Company Information

### `companyProfile()`

**Purpose:** Retrieve detailed company profile.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol

**Return Values:** `CompanyProfile|null`
- `symbol` - Ticker symbol
- `price` - Current stock price
- `beta` - Beta coefficient
- `volAvg` - Average trading volume
- `mktCap` - Market capitalization
- `lastDiv` - Last dividend
- `range` - 52-week price range
- `changes` - Price change
- `companyName` - Company name
- `currency` - Currency
- `cik` - CIK number (SEC)
- `isin` - ISIN code
- `cusip` - CUSIP code
- `exchange` - Exchange
- `exchangeShortName` - Exchange short name
- `industry` - Industry
- `website` - Website
- `description` - Company description
- `ceo` - CEO name
- `sector` - Sector
- `country` - Country
- `fullTimeEmployees` - Number of employees
- `phone` - Phone
- `address` - Address
- `city` - City
- `state` - State
- `zip` - ZIP code
- `dcfDiff` - DCF difference
- `dcf` - Discounted cash flow (DCF)
- `image` - Logo image URL
- `ipoDate` - IPO date
- `defaultImage` - Default image indicator
- `isEtf` - ETF indicator
- `isActivelyTrading` - Active trading indicator
- `isAdr` - ADR indicator
- `isFund` - Fund indicator

**API endpoint:** `https://financialmodelingprep.com/stable/profile`

---

### `companyProfileBulk()`

**Purpose:** Bulk retrieval of company profiles for all companies (streaming large datasets).

**Availability:** Worldwide

**Parameters:** None

**Return Values:** `iterable<CompanyProfile>` (same structure as `companyProfile()`)

**API endpoint:** `https://financialmodelingprep.com/stable/profile-bulk`

---

### `keyExecutives()`

**Purpose:** Retrieve the executives of a company. ETFs and other symbols without a management return no data. The compensation is filled for less than half of the executives (120 of the 274 sampled ones).

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol

**Return Values:** `iterable<KeyExecutive>`
- `title` - Title of the executive
- `name` - Name of the executive
- `pay` - Annual compensation, `null` when not disclosed
- `currencyPay` - Currency of the compensation
- `gender` - Gender (`male`, `female`), `null` when unknown
- `yearBorn` - Year of birth, `null` when unknown
- `titleSince` - Always `null` in the sampled responses, the type of a filled value is unknown
- `active` - Whether the executive is in office

**API endpoint:** `https://financialmodelingprep.com/stable/key-executives`

---

### `sharesFloat()`

**Purpose:** Retrieve shares float information for a specific symbol.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol

**Return Values:** `SharesFloat|null`
- `symbol` - Ticker symbol
- `date` - Date
- `freeFloat` - Free float percentage
- `floatShares` - Number of floating shares
- `outstandingShares` - Total outstanding shares
- `source` - Data source

**API endpoint:** `https://financialmodelingprep.com/stable/shares-float`

---

### `sharesFloatAll()`

**Purpose:** Retrieve shares float information for all companies (with pagination).

**Availability:** Worldwide

**Parameters:**
- `limit` (int, default: 1000) - Maximum number of records (1-5000)
- `page` (int, default: 0) - Page number

**Return Values:** `iterable<SharesFloat>` (same structure as `sharesFloat()`)

**API endpoint:** `https://financialmodelingprep.com/stable/shares-float-all`

---

### `pressReleasesLatest()`

**Purpose:** Retrieve latest press releases from companies.

**Availability:** Almost exclusively US-listed symbols, 743 of 750 records sampled on 2026-10-05

**Parameters:**
- `limit` (int) - Maximum number of records
- `page` (int, default: 0) - Page number

**Return Values:** `iterable<PressRelease>`
- `symbol` - Ticker symbol
- `date` - Release date
- `title` - Press release title
- `text` - Press release text

**API endpoint:** `https://financialmodelingprep.com/stable/news/press-releases-latest`

---

### `stockNewsLatest()`

**Purpose:** Retrieve latest stock news.

**Availability:** Not stated in the FMP docs

**Parameters:**
- `limit` (int, 1-250) - Maximum number of records
- `page` (int, default: 0) - Page number

**Return Values:** `iterable<StockNews>`
- `symbol` - Ticker symbol
- `publishedDate` - Publication date
- `title` - News title
- `image` - Image URL
- `site` - News source
- `text` - News text
- `url` - News URL

**API endpoint:** `https://financialmodelingprep.com/stable/news/stock-latest`

---

### `analystEstimates()`

**Purpose:** Retrieve analyst estimates for a company's financial results.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `period` (string, default: 'annual') - Period (annual/quarter)
- `page` (int, default: 0) - Page number
- `limit` (int, default: 6) - Maximum number of records

**Return Values:** `iterable<AnalystEstimate>`
- `symbol` - Ticker symbol
- `date` - Date
- `estimatedRevenueLow` - Lowest revenue estimate
- `estimatedRevenueHigh` - Highest revenue estimate
- `estimatedRevenueAvg` - Average revenue estimate
- `estimatedEbitdaLow` - Lowest EBITDA estimate
- `estimatedEbitdaHigh` - Highest EBITDA estimate
- `estimatedEbitdaAvg` - Average EBITDA estimate
- `estimatedEbitLow` - Lowest EBIT estimate
- `estimatedEbitHigh` - Highest EBIT estimate
- `estimatedEbitAvg` - Average EBIT estimate
- `estimatedNetIncomeLow` - Lowest net income estimate
- `estimatedNetIncomeHigh` - Highest net income estimate
- `estimatedNetIncomeAvg` - Average net income estimate
- `estimatedSgaExpenseLow` - Lowest SGA expense estimate
- `estimatedSgaExpenseHigh` - Highest SGA expense estimate
- `estimatedSgaExpenseAvg` - Average SGA expense estimate
- `estimatedEpsAvg` - Average EPS estimate
- `estimatedEpsHigh` - Highest EPS estimate
- `estimatedEpsLow` - Lowest EPS estimate
- `numberAnalystEstimatedRevenue` - Number of analysts estimating revenue
- `numberAnalystsEstimatedEps` - Number of analysts estimating EPS

**API endpoint:** `https://financialmodelingprep.com/stable/analyst-estimates`

---

### `financialScores()`

**Purpose:** Retrieve financial scores (ratings) for a specific company.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol

**Return Values:** `iterable<Scores>`
- `symbol` - Ticker symbol
- `altmanZScore` - Altman Z-Score (bankruptcy risk)
- `piotroskiScore` - Piotroski F-Score (financial strength)
- `workingCapital` - Working capital
- `totalAssets` - Total assets
- `retainedEarnings` - Retained earnings
- `ebit` - EBIT
- `marketCap` - Market capitalization
- `totalLiabilities` - Total liabilities
- `revenue` - Revenue

**API endpoint:** `https://financialmodelingprep.com/stable/financial-scores`

---

### `scoresBulk()`

**Purpose:** Bulk retrieval of financial scores for all companies.

**Availability:** Worldwide

**Parameters:** None

**Return Values:** `iterable<Scores>` (same structure as `financialScores()`)

**API endpoint:** `https://financialmodelingprep.com/stable/scores-bulk`

---

### `ratingBulk()`

**Purpose:** Bulk retrieval of the rating FMP computes from the fundamentals of every company. It is not an analyst rating, for those see `gradesConsensus()`.

**Availability:** Worldwide

**Parameters:** None

**Return Values:** `iterable<Rating>`
- `symbol` - Ticker symbol
- `date` - Date of the rating
- `rating` - Letter grade from `S+` (best) through `A`, `B` and `C` down to `D`, with an optional `+` or `-`
- `discountedCashFlowScore` - Score of the discounted cash flow valuation, from 1 (worst) to 5 (best)
- `returnOnEquityScore` - Score of the return on equity (1-5)
- `returnOnAssetsScore` - Score of the return on assets (1-5)
- `debtToEquityScore` - Score of the debt to equity ratio (1-5)
- `priceToEarningsScore` - Score of the price to earnings ratio (1-5)
- `priceToBookScore` - Score of the price to book ratio (1-5)

**API endpoint:** `https://financialmodelingprep.com/stable/rating-bulk`

---

### `peersBulk()`

**Purpose:** Bulk retrieval of stock peers (companies considered similar by industry, sector and market cap) for all symbols.

**Availability:** Worldwide

**Parameters:** None

**Return Values:** `iterable<PeersBulk>`
- `symbol` - Ticker symbol
- `peers` - List of peer ticker symbols (`list<non-empty-string>`)

**API endpoint:** `https://financialmodelingprep.com/stable/peers-bulk`

---

## Financial Statements

### `balanceSheetStatement()`

**Purpose:** Retrieve balance sheet statement for a specific company.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `limit` (int, default: 4) - Maximum number of records (1-1000)
- `period` (PeriodQuery|Period, default: FY) - Period (FY=annual, Q1-Q4=quarterly)

**Return Values:** `iterable<BalanceSheetStatement>`
- `symbol` - Ticker symbol
- `date` - Statement date
- `reportedCurrency` - Reporting currency
- `cik` - CIK number, `null` when FMP sends none
- `filingDate` - Filing date (null when the API has not published it yet)
- `acceptedDate` - Acceptance date, `null` when FMP sends none
- `fiscalYear` - Fiscal year
- `period` - Period
- `cashAndCashEquivalents` - Cash and cash equivalents
- `shortTermInvestments` - Short-term investments
- `cashAndShortTermInvestments` - Cash and short-term investments
- `netReceivables` - Net receivables
- `accountsReceivables` - Accounts receivables
- `otherReceivables` - Other receivables
- `inventory` - Inventory
- `prepaids` - Prepaid expenses
- `otherCurrentAssets` - Other current assets
- `totalCurrentAssets` - Total current assets
- `propertyPlantEquipmentNet` - Property, plant and equipment (net)
- `goodwill` - Goodwill
- `intangibleAssets` - Intangible assets
- `goodwillAndIntangibleAssets` - Goodwill and intangible assets
- `longTermInvestments` - Long-term investments
- `taxAssets` - Tax assets
- `otherNonCurrentAssets` - Other non-current assets
- `totalNonCurrentAssets` - Total non-current assets
- `otherAssets` - Other assets
- `totalAssets` - Total assets
- `totalPayables` - Total payables
- `accountPayables` - Account payables
- `otherPayables` - Other payables
- `accruedExpenses` - Accrued expenses
- `shortTermDebt` - Short-term debt
- `capitalLeaseObligationsCurrent` - Current capital lease obligations
- `taxPayables` - Tax payables
- `deferredRevenue` - Deferred revenue
- `otherCurrentLiabilities` - Other current liabilities
- `totalCurrentLiabilities` - Total current liabilities
- `longTermDebt` - Long-term debt
- `capitalLeaseObligationsNonCurrent` - Non-current capital lease obligations
- `deferredRevenueNonCurrent` - Non-current deferred revenue
- `deferredTaxLiabilitiesNonCurrent` - Non-current deferred tax liabilities
- `otherNonCurrentLiabilities` - Other non-current liabilities
- `totalNonCurrentLiabilities` - Total non-current liabilities
- `otherLiabilities` - Other liabilities
- `capitalLeaseObligations` - Capital lease obligations
- `totalLiabilities` - Total liabilities
- `treasuryStock` - Treasury stock
- `preferredStock` - Preferred stock
- `commonStock` - Common stock
- `retainedEarnings` - Retained earnings
- `additionalPaidInCapital` - Additional paid-in capital
- `accumulatedOtherComprehensiveIncomeLoss` - Accumulated other comprehensive income/loss
- `otherTotalStockholdersEquity` - Other total stockholders equity
- `totalStockholdersEquity` - Total stockholders equity
- `totalEquity` - Total equity
- `minorityInterest` - Minority interest
- `totalLiabilitiesAndTotalEquity` - Total liabilities and total equity
- `totalInvestments` - Total investments
- `totalDebt` - Total debt
- `netDebt` - Net debt

**API endpoint:** `https://financialmodelingprep.com/stable/balance-sheet-statement`

---

### `balanceSheetStatementBulk()`

**Purpose:** Bulk retrieval of balance sheets for all companies for a given period.

**Availability:** Worldwide

**Parameters:**
- `year` (int) - Year
- `period` (Period, default: FY) - Period

**Return Values:** `iterable<BalanceSheetStatement>` (same structure as `balanceSheetStatement()`)

**API endpoint:** `https://financialmodelingprep.com/stable/balance-sheet-statement-bulk`

---

### `balanceSheetStatementTtm()`

**Purpose:** Retrieve the balance sheets as of the end of every quarter, ordered from the newest to the oldest. A balance sheet is a snapshot, so unlike the other TTM endpoints nothing is summed: every record equals the quarterly balance sheet of the same date. AAPL returns 152 records reaching back to 1985.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `limit` (int|null) - Maximum number of records (1-1000), `null` uses the API default of 5

**Return Values:** `iterable<BalanceSheetStatement>` (same structure as `balanceSheetStatement()`)
- `symbol` - Ticker symbol
- `date` - Statement date
- `reportedCurrency` - Reporting currency
- `cik` - CIK number, `null` when FMP sends none
- `filingDate` - Filing date (null when the API has not published it yet)
- `acceptedDate` - Acceptance date, `null` when FMP sends none
- `fiscalYear` - Fiscal year
- `period` - Period
- `cashAndCashEquivalents` - Cash and cash equivalents
- `shortTermInvestments` - Short-term investments
- `cashAndShortTermInvestments` - Cash and short-term investments
- `netReceivables` - Net receivables
- `accountsReceivables` - Accounts receivables
- `otherReceivables` - Other receivables
- `inventory` - Inventory
- `prepaids` - Prepaid expenses
- `otherCurrentAssets` - Other current assets
- `totalCurrentAssets` - Total current assets
- `propertyPlantEquipmentNet` - Property, plant and equipment (net)
- `goodwill` - Goodwill
- `intangibleAssets` - Intangible assets
- `goodwillAndIntangibleAssets` - Goodwill and intangible assets
- `longTermInvestments` - Long-term investments
- `taxAssets` - Tax assets
- `otherNonCurrentAssets` - Other non-current assets
- `totalNonCurrentAssets` - Total non-current assets
- `otherAssets` - Other assets
- `totalAssets` - Total assets
- `totalPayables` - Total payables
- `accountPayables` - Account payables
- `otherPayables` - Other payables
- `accruedExpenses` - Accrued expenses
- `shortTermDebt` - Short-term debt
- `capitalLeaseObligationsCurrent` - Current capital lease obligations
- `taxPayables` - Tax payables
- `deferredRevenue` - Deferred revenue
- `otherCurrentLiabilities` - Other current liabilities
- `totalCurrentLiabilities` - Total current liabilities
- `longTermDebt` - Long-term debt
- `capitalLeaseObligationsNonCurrent` - Non-current capital lease obligations, always 0 here because the API leaves the field out of this endpoint
- `deferredRevenueNonCurrent` - Non-current deferred revenue
- `deferredTaxLiabilitiesNonCurrent` - Non-current deferred tax liabilities
- `otherNonCurrentLiabilities` - Other non-current liabilities
- `totalNonCurrentLiabilities` - Total non-current liabilities
- `otherLiabilities` - Other liabilities
- `capitalLeaseObligations` - Capital lease obligations
- `totalLiabilities` - Total liabilities
- `treasuryStock` - Treasury stock
- `preferredStock` - Preferred stock
- `commonStock` - Common stock
- `retainedEarnings` - Retained earnings
- `additionalPaidInCapital` - Additional paid-in capital
- `accumulatedOtherComprehensiveIncomeLoss` - Accumulated other comprehensive income/loss
- `otherTotalStockholdersEquity` - Other total stockholders equity
- `totalStockholdersEquity` - Total stockholders equity
- `totalEquity` - Total equity
- `minorityInterest` - Minority interest
- `totalLiabilitiesAndTotalEquity` - Total liabilities and total equity
- `totalInvestments` - Total investments
- `totalDebt` - Total debt
- `netDebt` - Net debt

**API endpoint:** `https://financialmodelingprep.com/stable/balance-sheet-statement-ttm`

---

### `incomeStatement()`

**Purpose:** Retrieve income statement for a specific company.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `limit` (int, default: 4) - Maximum number of records (1-1000)
- `period` (PeriodQuery|Period, default: FY) - Period

**Return Values:** `iterable<IncomeStatement>`
- `symbol` - Ticker symbol
- `date` - Statement date
- `reportedCurrency` - Reporting currency
- `cik` - CIK number, `null` when FMP sends none
- `filingDate` - Filing date (null when the API has not published it yet)
- `acceptedDate` - Acceptance date, `null` when FMP sends none
- `fiscalYear` - Fiscal year
- `period` - Period
- `revenue` - Revenue
- `costOfRevenue` - Cost of revenue
- `grossProfit` - Gross profit
- `researchAndDevelopmentExpenses` - Research and development expenses
- `generalAndAdministrativeExpenses` - General and administrative expenses
- `sellingAndMarketingExpenses` - Selling and marketing expenses
- `sellingGeneralAndAdministrativeExpenses` - Selling, general and administrative expenses
- `otherExpenses` - Other expenses
- `operatingExpenses` - Operating expenses
- `costAndExpenses` - Cost and expenses
- `netInterestIncome` - Net interest income
- `interestIncome` - Interest income
- `interestExpense` - Interest expense
- `depreciationAndAmortization` - Depreciation and amortization
- `ebitda` - EBITDA
- `ebit` - EBIT
- `nonOperatingIncomeExcludingInterest` - Non-operating income excluding interest
- `operatingIncome` - Operating income
- `totalOtherIncomeExpensesNet` - Total other income/expenses (net)
- `incomeBeforeTax` - Income before tax
- `incomeTaxExpense` - Income tax expense
- `netIncomeFromContinuingOperations` - Net income from continuing operations
- `netIncomeFromDiscontinuedOperations` - Net income from discontinued operations
- `otherAdjustmentsToNetIncome` - Other adjustments to net income
- `netIncome` - Net income
- `netIncomeDeductions` - Net income deductions
- `bottomLineNetIncome` - Bottom line net income
- `eps` - Earnings per share (basic)
- `epsDiluted` - Earnings per share (diluted)
- `weightedAverageShsOut` - Weighted average shares outstanding
- `weightedAverageShsOutDil` - Weighted average shares outstanding (diluted)

**API endpoint:** `https://financialmodelingprep.com/stable/income-statement`

---

### `incomeStatementBulk()`

**Purpose:** Bulk retrieval of income statements for all companies for a given period.

**Availability:** Worldwide

**Parameters:**
- `year` (int) - Year
- `period` (Period, default: FY) - Period

**Return Values:** `iterable<IncomeStatement>` (same structure as `incomeStatement()`)

**API endpoint:** `https://financialmodelingprep.com/stable/income-statement-bulk`

---

### `incomeStatementTtm()`

**Purpose:** Retrieve a historical series of trailing twelve months (TTM) income statements for a specific company, ordered from the newest to the oldest. Unlike `incomeStatement()`, every record aggregates the four quarters ending on `date`, so the endpoint returns a rolling series rather than a single snapshot (AAPL currently returns 50 records reaching back to 2014).

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `limit` (int|null) - Maximum number of records, `null` uses the API default

**Return Values:** `iterable<IncomeStatement>` (same structure as `incomeStatement()`)
- `symbol` - Ticker symbol
- `date` - End date of the trailing twelve months period
- `reportedCurrency` - Reporting currency
- `cik` - CIK identifier, `null` when FMP sends none
- `filingDate` - Filing date
- `acceptedDate` - Date and time the filing was accepted, `null` when FMP sends none
- `fiscalYear` - Fiscal year of the last included quarter
- `period` - Fiscal period of the last included quarter (`Period` enum)
- `revenue` - Revenue
- `costOfRevenue` - Cost of revenue
- `grossProfit` - Gross profit
- `researchAndDevelopmentExpenses` - Research and development expenses
- `generalAndAdministrativeExpenses` - General and administrative expenses
- `sellingAndMarketingExpenses` - Selling and marketing expenses
- `sellingGeneralAndAdministrativeExpenses` - Selling, general and administrative expenses
- `otherExpenses` - Other expenses
- `operatingExpenses` - Operating expenses
- `costAndExpenses` - Total costs and expenses
- `netInterestIncome` - Net interest income
- `interestIncome` - Interest income
- `interestExpense` - Interest expense
- `depreciationAndAmortization` - Depreciation and amortization
- `ebitda` - EBITDA
- `ebit` - EBIT
- `nonOperatingIncomeExcludingInterest` - Non-operating income excluding interest
- `operatingIncome` - Operating income
- `totalOtherIncomeExpensesNet` - Total other income and expenses, net
- `incomeBeforeTax` - Income before tax
- `incomeTaxExpense` - Income tax expense
- `netIncomeFromContinuingOperations` - Net income from continuing operations
- `netIncomeFromDiscontinuedOperations` - Net income from discontinued operations
- `otherAdjustmentsToNetIncome` - Other adjustments to net income
- `netIncome` - Net income
- `netIncomeDeductions` - Net income deductions
- `bottomLineNetIncome` - Bottom line net income
- `eps` - Earnings per share
- `epsDiluted` - Diluted earnings per share
- `weightedAverageShsOut` - Weighted average shares outstanding
- `weightedAverageShsOutDil` - Weighted average diluted shares outstanding

**API endpoint:** `https://financialmodelingprep.com/stable/income-statement-ttm`

---

### `cashFlowStatement()`

**Purpose:** Retrieve cash flow statement for a specific company.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `limit` (int, default: 4) - Maximum number of records (1-1000)
- `period` (PeriodQuery|Period, default: FY) - Period

**Return Values:** `iterable<CashFlowStatement>`
- `symbol` - Ticker symbol
- `date` - Statement date
- `reportedCurrency` - Reporting currency
- `cik` - CIK number, `null` when FMP sends none
- `filingDate` - Filing date (null when the API has not published it yet)
- `acceptedDate` - Acceptance date, `null` when FMP sends none
- `fiscalYear` - Fiscal year
- `period` - Period
- `netIncome` - Net income
- `depreciationAndAmortization` - Depreciation and amortization
- `deferredIncomeTax` - Deferred income tax
- `stockBasedCompensation` - Stock-based compensation
- `changeInWorkingCapital` - Change in working capital
- `accountsReceivables` - Accounts receivables
- `inventory` - Inventory
- `accountsPayables` - Accounts payables
- `otherWorkingCapital` - Other working capital
- `otherNonCashItems` - Other non-cash items
- `netCashProvidedByOperatingActivities` - Net cash provided by operating activities
- `investmentsInPropertyPlantAndEquipment` - Investments in property, plant and equipment
- `acquisitionsNet` - Acquisitions (net)
- `purchasesOfInvestments` - Purchases of investments
- `salesMaturitiesOfInvestments` - Sales/maturities of investments
- `otherInvestingActivities` - Other investing activities
- `netCashProvidedByInvestingActivities` - Net cash provided by investing activities
- `netDebtIssuance` - Net debt issuance
- `longTermNetDebtIssuance` - Long-term net debt issuance
- `shortTermNetDebtIssuance` - Short-term net debt issuance
- `netStockIssuance` - Net stock issuance
- `netCommonStockIssuance` - Net common stock issuance
- `commonStockIssuance` - Common stock issuance
- `commonStockRepurchased` - Common stock repurchased
- `netPreferredStockIssuance` - Net preferred stock issuance
- `netDividendsPaid` - Net dividends paid
- `commonDividendsPaid` - Common dividends paid
- `preferredDividendsPaid` - Preferred dividends paid
- `otherFinancingActivities` - Other financing activities
- `netCashProvidedByFinancingActivities` - Net cash provided by financing activities
- `effectOfForexChangesOnCash` - Effect of forex changes on cash
- `netChangeInCash` - Net change in cash
- `cashAtEndOfPeriod` - Cash at end of period
- `cashAtBeginningOfPeriod` - Cash at beginning of period
- `operatingCashFlow` - Operating cash flow
- `capitalExpenditure` - Capital expenditure
- `freeCashFlow` - Free cash flow
- `incomeTaxesPaid` - Income taxes paid
- `interestPaid` - Interest paid

**API endpoint:** `https://financialmodelingprep.com/stable/cash-flow-statement`

---

### `cashFlowStatementBulk()`

**Purpose:** Bulk retrieval of cash flow statements for all companies for a given period.

**Availability:** Worldwide

**Parameters:**
- `year` (int) - Year
- `period` (Period, default: FY) - Period

**Return Values:** `iterable<CashFlowStatement>` (same structure as `cashFlowStatement()`)

**API endpoint:** `https://financialmodelingprep.com/stable/cash-flow-statement-bulk`

---

### `cashFlowStatementTtm()`

**Purpose:** Retrieve a historical series of trailing twelve months (TTM) cash flow statements for a specific company, ordered from the newest to the oldest. Every record sums the four quarters ending on `date`; `cashAtBeginningOfPeriod` is the cash at the start of the first of them and `cashAtEndOfPeriod` the cash at the end of the last one. AAPL returns 147 records reaching back to 1989.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `limit` (int|null) - Maximum number of records (1-1000), `null` uses the API default of 5

**Return Values:** `iterable<CashFlowStatement>` (same structure as `cashFlowStatement()`)
- `symbol` - Ticker symbol
- `date` - Statement date
- `reportedCurrency` - Reporting currency
- `cik` - CIK number, `null` when FMP sends none
- `filingDate` - Filing date (null when the API has not published it yet)
- `acceptedDate` - Acceptance date, `null` when FMP sends none
- `fiscalYear` - Fiscal year
- `period` - Period
- `netIncome` - Net income
- `depreciationAndAmortization` - Depreciation and amortization
- `deferredIncomeTax` - Deferred income tax
- `stockBasedCompensation` - Stock-based compensation
- `changeInWorkingCapital` - Change in working capital
- `accountsReceivables` - Accounts receivables
- `inventory` - Inventory
- `accountsPayables` - Accounts payables
- `otherWorkingCapital` - Other working capital
- `otherNonCashItems` - Other non-cash items
- `netCashProvidedByOperatingActivities` - Net cash provided by operating activities
- `investmentsInPropertyPlantAndEquipment` - Investments in property, plant and equipment
- `acquisitionsNet` - Acquisitions (net)
- `purchasesOfInvestments` - Purchases of investments
- `salesMaturitiesOfInvestments` - Sales/maturities of investments
- `otherInvestingActivities` - Other investing activities
- `netCashProvidedByInvestingActivities` - Net cash provided by investing activities
- `netDebtIssuance` - Net debt issuance
- `longTermNetDebtIssuance` - Long-term net debt issuance
- `shortTermNetDebtIssuance` - Short-term net debt issuance
- `netStockIssuance` - Net stock issuance
- `netCommonStockIssuance` - Net common stock issuance
- `commonStockIssuance` - Common stock issuance
- `commonStockRepurchased` - Common stock repurchased
- `netPreferredStockIssuance` - Net preferred stock issuance
- `netDividendsPaid` - Net dividends paid
- `commonDividendsPaid` - Common dividends paid
- `preferredDividendsPaid` - Preferred dividends paid
- `otherFinancingActivities` - Other financing activities
- `netCashProvidedByFinancingActivities` - Net cash provided by financing activities
- `effectOfForexChangesOnCash` - Effect of forex changes on cash
- `netChangeInCash` - Net change in cash
- `cashAtEndOfPeriod` - Cash at end of period
- `cashAtBeginningOfPeriod` - Cash at beginning of period
- `operatingCashFlow` - Operating cash flow
- `capitalExpenditure` - Capital expenditure
- `freeCashFlow` - Free cash flow
- `incomeTaxesPaid` - Income taxes paid
- `interestPaid` - Interest paid

**API endpoint:** `https://financialmodelingprep.com/stable/cash-flow-statement-ttm`

---

### `latestFinancialStatements()`

**Purpose:** Retrieve latest financial statements across all companies.

**Availability:** Worldwide

**Parameters:**
- `page` (int, default: 0) - Page number (0-100)
- `limit` (int, default: 250) - Maximum number of records (1-250)

**Return Values:** `iterable<LatestFinancialStatement>`
- `symbol` - Ticker symbol
- `annualFillingDate` - Latest annual statement date
- `quarterFillingDate` - Latest quarterly statement date

**API endpoint:** `https://financialmodelingprep.com/stable/latest-financial-statements`

---

## Financial Statement Growth

### `incomeStatementGrowth()`

**Purpose:** Retrieve year-over-year growth of income statement items.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `limit` (int|null, default: null) - Maximum number of records
- `period` (PeriodQuery|null, default: null) - Period

**Return Values:** `iterable<IncomeStatementGrowth>`
Contains percentage growth of all income statement items (e.g., revenue growth, net income growth, etc.)

**API endpoint:** `https://financialmodelingprep.com/api/v3/income-statement-growth/{symbol}`

---

### `incomeStatementGrowthBulk()`

**Purpose:** Bulk retrieval of income statement growth for all companies.

**Availability:** Worldwide

**Parameters:**
- `year` (int) - Year
- `period` (Period) - Period

**Return Values:** `iterable<IncomeStatementGrowthBulk>`

**API endpoint:** `https://financialmodelingprep.com/stable/income-statement-growth-bulk`

---

### `balanceSheetStatementGrowth()`

**Purpose:** Retrieve year-over-year growth of balance sheet items.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `limit` (int|null, default: null) - Maximum number of records
- `period` (PeriodQuery|null, default: null) - Period

**Return Values:** `iterable<BalanceSheetStatementGrowth>`
Contains percentage growth of all balance sheet items

**API endpoint:** `https://financialmodelingprep.com/api/v3/balance-sheet-statement-growth/{symbol}`

---

### `balanceSheetStatementGrowthBulk()`

**Purpose:** Bulk retrieval of balance sheet growth for all companies.

**Availability:** Worldwide

**Parameters:**
- `year` (int) - Year
- `period` (Period) - Period

**Return Values:** `iterable<BalanceSheetStatementGrowthBulk>`

**API endpoint:** `https://financialmodelingprep.com/stable/balance-sheet-statement-growth-bulk`

---

### `cashFlowStatementGrowth()`

**Purpose:** Retrieve year-over-year growth of cash flow statement items.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `limit` (int|null, default: null) - Maximum number of records
- `period` (PeriodQuery|null, default: null) - Period

**Return Values:** `iterable<CashFlowStatementGrowth>`
Contains percentage growth of all cash flow statement items

**API endpoint:** `https://financialmodelingprep.com/api/v3/cash-flow-statement-growth/{symbol}`

---

### `cashFlowStatementGrowthBulk()`

**Purpose:** Bulk retrieval of cash flow growth for all companies.

**Availability:** Worldwide

**Parameters:**
- `year` (int) - Year
- `period` (Period) - Period

**Return Values:** `iterable<CashFlowStatementGrowthBulk>`

**API endpoint:** `https://financialmodelingprep.com/stable/cash-flow-statement-growth-bulk`

---

### `financialGrowth()`

**Purpose:** Retrieve the growth of the key figures of the income statement, balance sheet and cash flow statement of a company, ordered from the newest to the oldest period. The growth rates are fractions (0.064 stands for 6.4 %) measured against the previous period: the previous fiscal year for an annual record, the previous quarter for a quarterly one. The values over three, five and ten years are total, not annualized, growth.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `limit` (int|null) - Maximum number of records (1-1000), `null` uses the API default of 5
- `period` (PeriodQuery|null) - Period (FY/annual, Q1-Q4, quarter), `null` uses the API default of fiscal years

**Return Values:** `iterable<FinancialGrowth>`
- `symbol` - Ticker symbol
- `date` - Last day of the fiscal period
- `fiscalYear` - Fiscal year
- `period` - Fiscal period (`Period` enum)
- `reportedCurrency` - Reporting currency
- `revenueGrowth` - Growth of revenue
- `grossProfitGrowth` - Growth of gross profit
- `ebitgrowth` - Growth of EBIT
- `operatingIncomeGrowth` - Growth of operating income
- `netIncomeGrowth` - Growth of net income
- `epsgrowth` - Growth of earnings per share
- `epsdilutedGrowth` - Growth of diluted earnings per share
- `weightedAverageSharesGrowth` - Growth of the weighted average number of shares outstanding
- `weightedAverageSharesDilutedGrowth` - Growth of the diluted weighted average number of shares outstanding
- `dividendsPerShareGrowth` - Growth of dividends per share
- `operatingCashFlowGrowth` - Growth of operating cash flow
- `receivablesGrowth` - Growth of receivables
- `inventoryGrowth` - Growth of inventory
- `assetGrowth` - Growth of total assets
- `bookValueperShareGrowth` - Growth of book value per share
- `debtGrowth` - Growth of total debt
- `rdexpenseGrowth` - Growth of research and development expenses
- `sgaexpensesGrowth` - Growth of selling, general and administrative expenses
- `freeCashFlowGrowth` - Growth of free cash flow
- `tenYRevenueGrowthPerShare` - Total growth of revenue per share over ten years
- `fiveYRevenueGrowthPerShare` - Total growth of revenue per share over five years
- `threeYRevenueGrowthPerShare` - Total growth of revenue per share over three years
- `tenYOperatingCFGrowthPerShare` - Total growth of operating cash flow per share over ten years
- `fiveYOperatingCFGrowthPerShare` - Total growth of operating cash flow per share over five years
- `threeYOperatingCFGrowthPerShare` - Total growth of operating cash flow per share over three years
- `tenYNetIncomeGrowthPerShare` - Total growth of net income per share over ten years
- `fiveYNetIncomeGrowthPerShare` - Total growth of net income per share over five years
- `threeYNetIncomeGrowthPerShare` - Total growth of net income per share over three years
- `tenYShareholdersEquityGrowthPerShare` - Total growth of shareholders equity per share over ten years
- `fiveYShareholdersEquityGrowthPerShare` - Total growth of shareholders equity per share over five years
- `threeYShareholdersEquityGrowthPerShare` - Total growth of shareholders equity per share over three years
- `tenYDividendperShareGrowthPerShare` - Total growth of dividends per share over ten years
- `fiveYDividendperShareGrowthPerShare` - Total growth of dividends per share over five years
- `threeYDividendperShareGrowthPerShare` - Total growth of dividends per share over three years
- `ebitdaGrowth` - Growth of EBITDA
- `growthCapitalExpenditure` - Growth of capital expenditure
- `tenYBottomLineNetIncomeGrowthPerShare` - Total growth of bottom line net income per share over ten years
- `fiveYBottomLineNetIncomeGrowthPerShare` - Total growth of bottom line net income per share over five years
- `threeYBottomLineNetIncomeGrowthPerShare` - Total growth of bottom line net income per share over three years

**API endpoint:** `https://financialmodelingprep.com/stable/financial-growth`

---

## Revenue Segmentation

### `revenueProductSegmentation()`

**Purpose:** Retrieve the revenue breakdown by product line for a company.

**Availability:** Complete only for US-listed symbols (with gaps for foreign issuers). A foreign listing of a US company is not a substitute, request the US listing of the company instead: of 55 such listings sampled on 2026-10-05 whose US listing has data, 38 returned nothing, 11 ended before the latest fiscal year (for example MSF.DE ends with 2025-06-30 while MSFT has 2026-06-30) and 6 returned fewer records. Foreign listings of foreign companies (for example SAP.DE, 7203.T, CEZ.PR) return next to no data. The FMP docs do not state the availability

**Parameters:**
- `symbol` (string) - Ticker symbol
- `period` (PeriodQuery, default: PeriodQuery::Annual) - Period (`annual` or `quarter`)

**Return Values:** `iterable<RevenueProductSegmentation>`
- `symbol` - Ticker symbol
- `fiscalYear` - Fiscal year of the reported period
- `period` - Fiscal period (`FY`, `Q1`, `Q2`, `Q3`, `Q4`)
- `reportedCurrency` - Currency used in the filing
- `date` - Period end date
- `data` - Map of product line name to revenue (`array<string, float>`)

**API endpoint:** `https://financialmodelingprep.com/stable/revenue-product-segmentation`

---

### `revenueGeographicSegmentation()`

**Purpose:** Retrieve the revenue breakdown by geographic region for a company.

**Availability:** Complete only for US-listed symbols (with gaps for foreign issuers). A foreign listing of a US company is not a substitute, request the US listing of the company instead: of 55 such listings sampled on 2026-10-05 whose US listing has data, 38 returned nothing, 11 ended before the latest fiscal year (for example MSF.DE ends with 2025-06-30 while MSFT has 2026-06-30) and 6 returned fewer records. Foreign listings of foreign companies (for example SAP.DE, 7203.T, CEZ.PR) return next to no data. The FMP docs do not state the availability

**Parameters:**
- `symbol` (string) - Ticker symbol
- `period` (PeriodQuery, default: PeriodQuery::Annual) - Period (`annual` or `quarter`)

**Return Values:** `iterable<RevenueGeographicSegmentation>`
- `symbol` - Ticker symbol
- `fiscalYear` - Fiscal year of the reported period
- `period` - Fiscal period (`FY`, `Q1`, `Q2`, `Q3`, `Q4`)
- `reportedCurrency` - Currency used in the filing
- `date` - Period end date
- `data` - Map of geographic region name to revenue (`array<string, float>`)

**API endpoint:** `https://financialmodelingprep.com/stable/revenue-geographic-segmentation`

---

## Event Calendars

### `dividendsCalendar()`

**Purpose:** Retrieve dividend calendar for a given time period.

**Availability:** Worldwide

**Parameters:**
- `from` (DateTimeImmutable) - Start date
- `to` (DateTimeImmutable) - End date
- `logger` (LoggerInterface|null, default: null) - Optional logger

**Return Values:** `iterable<Dividend>`
- `date` - Dividend date
- `label` - Description
- `adjDividend` - Adjusted dividend
- `symbol` - Ticker symbol
- `dividend` - Dividend amount
- `recordDate` - Record date
- `paymentDate` - Payment date
- `declarationDate` - Declaration date

**API endpoint:** `https://financialmodelingprep.com/stable/dividends-calendar`

---

### `dividends()`

**Purpose:** Retrieve historical dividends for a specific symbol.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `limit` (int|null, default: null) - Maximum number of records (1-1000)

**Return Values:** `iterable<Dividend>` (same structure as `dividendsCalendar()`)

**API endpoint:** `https://financialmodelingprep.com/stable/dividends`

---

### `earningsCalendar()`

**Purpose:** Retrieve earnings announcement calendar for a given time period.

**Availability:** Worldwide

**Parameters:**
- `from` (DateTimeImmutable) - Start date
- `to` (DateTimeImmutable) - End date
- `logger` (LoggerInterface|null, default: null) - Optional logger

**Return Values:** `iterable<EarningsCalendarItem>`
- `symbol` - Ticker symbol
- `date` - Announcement date
- `epsActual` - Actual EPS (nullable when not yet reported)
- `epsEstimated` - Estimated EPS (nullable)
- `revenueActual` - Actual revenue (nullable when not yet reported)
- `revenueEstimated` - Estimated revenue (nullable)
- `lastUpdated` - Last update date

**API endpoint:** `https://financialmodelingprep.com/stable/earnings-calendar`

---

### `detailedEarningsCalendar()`

**Purpose:** Retrieve the earnings announcement calendar with the additional report-time fields exposed by passing `includeReportTimes=true` to the stable earnings calendar endpoint. Compared to `earningsCalendar()`, each item additionally carries the announcement `time` window (`bmo` = before market open, `amc` = after market close, or `null` when unspecified), the `periodEnding` of the fiscal period being reported, the `fiscalPeriod` and `fiscalYear` being reported, and a `confirmed` flag. Requests are automatically paginated over the date range.

**Availability:** Worldwide

**Parameters:**
- `from` (DateTimeImmutable) - Start date
- `to` (DateTimeImmutable) - End date
- `logger` (LoggerInterface|null, default: null) - Optional logger

**Return Values:** `iterable<DetailedEarningsCalendarItem>`
- `symbol` - Ticker symbol
- `date` - Announcement date
- `epsActual` - Actual EPS (nullable when not yet reported)
- `epsEstimated` - Estimated EPS (nullable)
- `revenueActual` - Actual revenue (nullable when not yet reported)
- `revenueEstimated` - Estimated revenue (nullable)
- `time` - Announcement time window: `bmo` (before market open), `amc` (after market close), or `null` when unspecified
- `periodEnding` - End date of the fiscal period being reported in `Y-m-d` format (nullable)
- `fiscalPeriod` - Fiscal quarter being reported as a `Period` enum (`Q1`, `Q2`, `Q3`, `Q4`)
- `fiscalYear` - Fiscal year being reported as an integer
- `confirmed` - Whether the announcement date is confirmed
- `lastUpdated` - Last update date

**API endpoint:** `https://financialmodelingprep.com/stable/earnings-calendar?includeReportTimes=true`

---

### `earnings()`

**Purpose:** Retrieve upcoming and historical earnings reports for a single company, ordered from the newest to the oldest. The first record is usually the next scheduled report with `null` actual values, the remaining records provide the beat/miss history.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `limit` (int|null) - Maximum number of records, `null` uses the API default

**Return Values:** `iterable<EarningsCalendarItem>`
- `symbol` - Ticker symbol
- `date` - Report date
- `epsActual` - Reported earnings per share, `null` for upcoming reports
- `epsEstimated` - Estimated earnings per share, `null` when no estimate is available
- `revenueActual` - Reported revenue, `null` for upcoming reports
- `revenueEstimated` - Estimated revenue, `null` when no estimate is available
- `lastUpdated` - Date the record was last updated

**API endpoint:** `https://financialmodelingprep.com/stable/earnings`

---

### `detailedEarnings()`

**Purpose:** Retrieve the upcoming and historical earnings reports of a single company with the additional report-time fields exposed by passing `includeReportTimes=true` to the stable earnings endpoint, ordered from the newest to the oldest. Without a limit the whole history is returned (AAPL: 166 reports back to 1985-09-30 on 2026-12-06). Compared to `earnings()`, each item additionally carries the announcement `time` window, the `periodEnding` of the fiscal period being reported, the `fiscalPeriod` and `fiscalYear` being reported, and a `confirmed` flag.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `limit` (int|null) - Maximum number of records, `null` returns the whole history

**Return Values:** `iterable<DetailedEarningsCalendarItem>`
- `symbol` - Ticker symbol
- `date` - Report date
- `epsActual` - Reported earnings per share, `null` for upcoming reports
- `epsEstimated` - Estimated earnings per share, `null` when no estimate is available
- `revenueActual` - Reported revenue, `null` for upcoming reports
- `revenueEstimated` - Estimated revenue, `null` when no estimate is available
- `time` - Announcement time window: `bmo` (before market open), `amc` (after market close), or `null` when unspecified
- `periodEnding` - End date of the fiscal period being reported in `Y-m-d` format (nullable)
- `fiscalPeriod` - Fiscal quarter being reported as a `Period` enum (`Q1`, `Q2`, `Q3`, `Q4`)
- `fiscalYear` - Fiscal year being reported as an integer
- `confirmed` - Whether the report date is confirmed
- `lastUpdated` - Date the record was last updated

**API endpoint:** `https://financialmodelingprep.com/stable/earnings?includeReportTimes=true`

---

### `earningsSurprisesBulk()`

**Purpose:** Bulk retrieval of the reported and estimated earnings per share of every earnings report dated in the given year, for all companies. Only reports that already took place are returned (51 225 rows for 2026 on 2026-10-13, 66 751 rows for 2025).

**Availability:** Worldwide

**Parameters:**
- `year` (int) - Year of the reports, required by the API

**Return Values:** `iterable<EarningsSurprise>`
- `symbol` - Ticker symbol
- `date` - Date of the earnings report
- `epsActual` - Reported earnings per share, `null` in rare cases
- `epsEstimated` - Estimated earnings per share
- `lastUpdated` - Date the record was last updated

**API endpoint:** `https://financialmodelingprep.com/stable/earnings-surprises-bulk`

---

### `splits()`

**Purpose:** Retrieve the full historical stock split record for a single symbol. The ratio is not always made of integers: FMP sends a few numerators and denominators with decimals (`2.49:1` for the ADR ratio change of RYAAY, `1:2.5` for the reverse split of USCMF), 7 of the 7 021 splits between 2024-09-13 and 2026-11-26.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol

**Return Values:** `iterable<StockSplit>`
- `symbol` - Ticker symbol
- `date` - Split date
- `numerator` - Split ratio numerator (`int`, or `float` when FMP sends it with decimals)
- `denominator` - Split ratio denominator (`int`, or `float` when FMP sends it with decimals)
- `splitType` - Type of split (`stock-split`, `stock-dividend`, `bonus-issue`, `spin-off`, `adr-change`, `rights-issue`, or `null`)

**API endpoint:** `https://financialmodelingprep.com/stable/splits`

---

### `splitsCalendar()`

**Purpose:** Retrieve stock splits calendar for a given time period. The ratio is not always made of integers: FMP sends a few numerators and denominators with decimals (`2.49:1` for the ADR ratio change of RYAAY, `1:2.5` for the reverse split of USCMF), 7 of the 7 021 splits between 2024-09-13 and 2026-11-26.

**Availability:** Worldwide

**Parameters:**
- `from` (DateTimeImmutable) - Start date
- `to` (DateTimeImmutable) - End date
- `logger` (LoggerInterface|null, default: null) - Optional logger

**Return Values:** `iterable<StockSplit>`
- `symbol` - Ticker symbol
- `date` - Split date
- `numerator` - Split ratio numerator (`int`, or `float` when FMP sends it with decimals)
- `denominator` - Split ratio denominator (`int`, or `float` when FMP sends it with decimals)
- `splitType` - Type of split (`stock-split`, `stock-dividend`, `bonus-issue`, `spin-off`, `adr-change`, `rights-issue`, or `null`)

**API endpoint:** `https://financialmodelingprep.com/stable/splits-calendar`

---

### `iposCalendar()`

**Purpose:** Retrieve the calendar of expected and priced initial public offerings for a given time period. Automatically paginated via the standard calendar paginator, the API fills at most about 90 days before `to` per request.

**Availability:** Flagged as worldwide in the FMP docs and foreign exchanges made up about half of the records in the sampled quarters of 2023 and 2024, but their share fell to a few percent by the end of 2025 and the records dated April 2026 or later are IPOs on NYSE and NASDAQ only (observed on 2026-10-13)

**Parameters:**
- `from` (DateTimeImmutable) - Start date
- `to` (DateTimeImmutable) - End date
- `logger` (LoggerInterface|null, default: null) - Optional logger

**Return Values:** `iterable<IpoCalendarItem>`
- `symbol` - Ticker symbol
- `date` - Date of the IPO in the `Y-m-d` format
- `daa` - The date as an ISO 8601 timestamp in UTC, it may fall on the day after `date`
- `company` - Company name
- `exchange` - Exchange code (for example NASDAQ, NYSE, HKSE), `null` in rare cases
- `actions` - Status of the IPO (`Expected`, `Priced`, `Filed`, `Amended`), older records use lower case
- `shares` - Number of shares offered, `null` when unknown
- `priceRange` - Price range (for example "17.00 - 19.00"), a single price for a priced IPO, `null` when unknown
- `dealSize` - Size of the offering in the currency of the listing, rounded to a whole number, `null` when unknown
- `marketCap` - Market capitalization in the currency of the listing, rounded to a whole number, `null` when unknown

**API endpoint:** `https://financialmodelingprep.com/stable/ipos-calendar`

---

### `iposProspectus()`

**Purpose:** Retrieve the registration statements and prospectuses of offerings filed with the SEC (`S-1`, `F-1`, their `/A` amendments and the final `424B4`) that the SEC accepted in a given time period, newest acceptance first. Not paginated: one request answers the whole window (4 940 records for 2024-01-01 to 2026-10-30, observed on 2026-10-30); without `from` and `to` the API answers the last three months. The feed carries listed companies' resale and shelf registrations too, so a filing alone does not mean an upcoming IPO (only 19 of the 100 symbols filed in September and October 2026 were in the IPO calendar).

**Availability:** Not stated in the FMP docs; the records are filings with the SEC, so they cover offerings on US exchanges

**Parameters:**
- `from` (DateTimeImmutable) - Start date of the acceptance
- `to` (DateTimeImmutable) - End date of the acceptance

**Return Values:** `iterable<IpoProspectus>`
- `symbol` - Ticker symbol
- `acceptedDate` - Date the SEC accepted the filing in the `Y-m-d` format
- `filingDate` - Filing date in the `Y-m-d` format, it may fall on the day after `acceptedDate`
- `ipoDate` - IPO date in the `Y-m-d` format, often long before the filing for a listed company's registration
- `cik` - Central index key of the company, zero-padded to ten digits
- `pricePublicPerShare` - Offering price per share in US dollars (the final price in a `424B4`)
- `pricePublicTotal` - Gross proceeds in US dollars, rounded to a whole number
- `discountsAndCommissionsPerShare` - Underwriting discount per share in US dollars, `null` in rare cases
- `discountsAndCommissionsTotal` - Underwriting discount in US dollars as sent, rounded to a whole number, `null` in rare cases (a few records carry the per-share figure here)
- `proceedsBeforeExpensesPerShare` - Proceeds per share after the discount in US dollars
- `proceedsBeforeExpensesTotal` - Proceeds after the discount in US dollars, rounded to a whole number
- `form` - Form type (`S-1`, `S-1/A`, `F-1`, `F-1/A`, `424B4`)
- `url` - Link to the filing on sec.gov

**API endpoint:** `https://financialmodelingprep.com/stable/ipos-prospectus`

---

### `economicCalendar()`

**Purpose:** Retrieve calendar of upcoming and past economic data releases (macroeconomic indicators, central bank speeches, employment data, etc.) for a given time period. Automatically paginated via the standard calendar paginator to handle large result sets.

**Availability:** Not company specific

**Parameters:**
- `from` (DateTimeImmutable) - Start date
- `to` (DateTimeImmutable) - End date
- `logger` (LoggerInterface|null, default: null) - Optional logger

**Return Values:** `iterable<EconomicCalendarItem>`
- `date` - Event datetime in `Y-m-d H:i:s` format
- `country` - ISO 3166-1 alpha-2 country code (e.g. `US`, `JP`, `DE`)
- `event` - Event name (e.g. `CPI (Apr)`, `Fed Waller Speech`)
- `currency` - ISO 4217 currency code (e.g. `USD`, `EUR`, `JPY`)
- `previous` - Previous reading (nullable)
- `estimate` - Consensus estimate (nullable)
- `actual` - Actual reading (nullable when not yet released)
- `change` - Difference between actual and previous (nullable)
- `impact` - Expected market impact (`Low`, `Medium`, `High`)
- `changePercentage` - Percentage change from previous (nullable)
- `unit` - Unit of measurement (`K`, `M`, `B`, `T`, `%`, or `null`)

**API endpoint:** `https://financialmodelingprep.com/stable/economic-calendar`

---

## Market Data and Quotes

### `quote()`

**Purpose:** Retrieve the full quote for a single symbol. Works for stocks, ETFs, indexes, forex pairs and cryptocurrencies.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol

**Return Values:** `Quote|null` (`null` when the symbol is unknown)
- `symbol` - Ticker symbol
- `name` - Instrument name
- `exchange` - Exchange code (for example NASDAQ, XETRA, FOREX, CRYPTO, INDEX), `null` for a few stale records last quoted years ago (SNDS, 2026-11-11)
- `price` - Current price
- `changePercentage` - Price change in percent
- `change` - Absolute price change
- `volume` - Traded volume (float for cryptocurrencies)
- `dayLow` - Lowest price of the day
- `dayHigh` - Highest price of the day
- `yearHigh` - 52 week high
- `yearLow` - 52 week low
- `marketCap` - Market capitalization, `null` for forex pairs and 0 for indexes
- `priceAvg50` - 50 day moving average
- `priceAvg200` - 200 day moving average
- `open` - Opening price
- `previousClose` - Previous closing price
- `timestamp` - Unix timestamp of the quote in whole seconds; FMP sends some with milliseconds as a float (KZMS.ME, 2026-11-11), which are cut to the second

**API endpoint:** `https://financialmodelingprep.com/stable/quote`

---

### `batchQuote()`

**Purpose:** Retrieve the full quotes of several symbols at once. Stocks, ETFs, indexes, cryptocurrencies, forex pairs and commodities can be mixed in one list. A symbol unknown to the API is left out of the result. The API answers at most 1000 symbols per request and silently drops the rest, so the client splits a longer list into several requests automatically. An empty list sends no request.

**Availability:** Worldwide

**Parameters:**
- `symbols` (list<string>) - Ticker symbols

**Return Values:** `iterable<Quote>` (same structure as `quote()`, delisted symbols return `null` in some of the price fields)
- `symbol` - Ticker symbol
- `name` - Instrument name
- `exchange` - Exchange code (for example NASDAQ, XETRA, FOREX, CRYPTO, INDEX), `null` for a few stale records last quoted years ago (SNDS, 2026-11-11)
- `price` - Current price
- `changePercentage` - Price change in percent
- `change` - Absolute price change
- `volume` - Traded volume (float for cryptocurrencies)
- `dayLow` - Lowest price of the day
- `dayHigh` - Highest price of the day
- `yearHigh` - 52 week high
- `yearLow` - 52 week low
- `marketCap` - Market capitalization, `null` for forex pairs and 0 for indexes
- `priceAvg50` - 50 day moving average
- `priceAvg200` - 200 day moving average
- `open` - Opening price
- `previousClose` - Previous closing price
- `timestamp` - Unix timestamp of the quote in whole seconds; FMP sends some with milliseconds as a float (KZMS.ME, 2026-11-11), which are cut to the second

**API endpoint:** `https://financialmodelingprep.com/stable/batch-quote`

---

### `batchExchangeQuote()`

**Purpose:** Retrieve current quotes for all stocks on a specific exchange (simplified version).

**Availability:** Worldwide

**Parameters:**
- `exchange` (string) - Exchange name (e.g., "NYSE", "NASDAQ")

**Return Values:** `iterable<BatchExchangeQuote>`
- `symbol` - Ticker symbol
- `name` - Company name
- `price` - Current price
- `changesPercentage` - Percentage change
- `change` - Absolute change
- `dayLow` - Daily low
- `dayHigh` - Daily high
- `yearHigh` - 52-week high
- `yearLow` - 52-week low
- `marketCap` - Market capitalization
- `priceAvg50` - 50-day average price
- `priceAvg200` - 200-day average price
- `exchange` - Exchange
- `volume` - Trading volume
- `avgVolume` - Average volume
- `open` - Opening price
- `previousClose` - Previous close
- `eps` - Earnings per share
- `pe` - P/E ratio
- `sharesOutstanding` - Outstanding shares
- `timestamp` - Timestamp

**API endpoint:** `https://financialmodelingprep.com/stable/batch-exchange-quote`

---

### `batchExchangeQuoteDetailed()`

**Purpose:** Retrieve detailed quotes for all stocks on a specific exchange (extended version).

**Availability:** Worldwide

**Parameters:**
- `exchange` (string) - Exchange name

**Return Values:** `iterable<BatchExchangeDetailedQuote>`
- `symbol` - Ticker symbol
- `name` - Instrument name
- `exchange` - Exchange code, `null` for a few stale records last quoted years ago: on 2026-11-11 AMEX, NYSE and NASDAQ each carried one (SNDS, BGF, FUSVX), all with the timestamp of 2019-06-28 and `isActivelyTrading: false` in their profile
- `price` - Current price
- `changePercentage` - Price change in percent
- `change` - Absolute price change
- `volume` - Traded volume (float for cryptocurrencies)
- `dayLow` - Lowest price of the day
- `dayHigh` - Highest price of the day
- `yearHigh` - 52 week high
- `yearLow` - 52 week low
- `marketCap` - Market capitalization
- `priceAvg50` - 50 day moving average
- `priceAvg200` - 200 day moving average
- `open` - Opening price
- `previousClose` - Previous closing price
- `timestamp` - Unix timestamp of the quote in whole seconds, years old for a record that no longer trades; FMP sends some with milliseconds as a float (on 2026-11-11 19 records on BSE, 2 on MCX and 3 on OTC), which are cut to the second

**API endpoint:** `https://financialmodelingprep.com/stable/batch-exchange-quote`

---

### `batchForexQuotes()`

**Purpose:** Retrieve current quotes for all forex currency pairs.

**Availability:** Not company specific

**Parameters:** None

**Return Values:** `iterable<BatchForexQuote>`
- `symbol` - Currency pair symbol (e.g., "EUR/USD")
- `name` - Pair name
- `price` - Current rate
- `changesPercentage` - Percentage change
- `change` - Absolute change
- `dayLow` - Daily low
- `dayHigh` - Daily high
- `yearHigh` - 52-week high
- `yearLow` - 52-week low
- `marketCap` - Market capitalization
- `priceAvg50` - 50-day average
- `priceAvg200` - 200-day average
- `exchange` - Exchange/platform
- `volume` - Volume
- `avgVolume` - Average volume
- `open` - Opening rate
- `previousClose` - Previous close
- `eps` - EPS (not relevant for forex)
- `pe` - P/E (not relevant for forex)
- `earningsAnnouncement` - Announcement date
- `sharesOutstanding` - Outstanding shares
- `timestamp` - Timestamp

**API endpoint:** `https://financialmodelingprep.com/stable/batch-forex-quotes`

---

### `eodBulkQuotes()`

**Purpose:** Retrieve end-of-day quotes for all stocks for a given date.

**Availability:** Worldwide

**Parameters:**
- `date` (DateTimeImmutable) - Date for which to retrieve EOD data

**Return Values:** `iterable<EodQuote>`
- `symbol` - Ticker symbol
- `open` - Opening price
- `high` - Highest price of the day
- `low` - Lowest price of the day
- `close` - Closing price
- `volume` - Trading volume

**API endpoint:** `https://financialmodelingprep.com/stable/eod-bulk`

---

### `historicalPriceEod()`

**Purpose:** Retrieve historical daily prices for a specific symbol in a given time period. The same endpoint also serves forex pairs (e.g. `EURUSD`), which return the identical field structure.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `from` (DateTimeImmutable) - Start date
- `to` (DateTimeImmutable) - End date

**Return Values:** `iterable<HistoricalPriceEod>`
- `date` - Date
- `open` - Opening price
- `high` - Highest price
- `low` - Lowest price
- `close` - Closing price
- `adjClose` - Adjusted closing price
- `volume` - Trading volume
- `unadjustedVolume` - Unadjusted volume
- `change` - Price change
- `changePercent` - Percentage change (derived from `change` and previous close when the API returns null)
- `vwap` - Volume-weighted average price (derived as the average of `open`, `high`, `low` and `close` when the API returns null)
- `label` - Description
- `changeOverTime` - Change over time

**Note:** The API returns at most 5000 records per request; the client automatically issues follow-up requests to cover the entire date range.

**API endpoint:** `https://financialmodelingprep.com/stable/historical-price-eod/full`

---

### `historicalPriceEodNonSplitAdjusted()`

**Purpose:** Retrieve historical daily prices without stock split adjustments for a specific symbol in a given time period.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `from` (DateTimeImmutable) - Start date
- `to` (DateTimeImmutable) - End date

**Return Values:** `iterable<HistoricalPriceEodNonSplitAdjusted>`
- `symbol` - Ticker symbol
- `date` - Date
- `adjOpen` - Opening price without split adjustments
- `adjHigh` - Highest price without split adjustments
- `adjLow` - Lowest price without split adjustments
- `adjClose` - Closing price without split adjustments
- `volume` - Trading volume

**Note:** The API returns at most 5000 records per request; the client automatically issues follow-up requests to cover the entire date range.

**API endpoint:** `https://financialmodelingprep.com/stable/historical-price-eod/non-split-adjusted`

---

### `historicalPriceEodLight()`

**Purpose:** Retrieve a lightweight variant of historical daily prices (closing price and volume only) for a specific symbol in a given time period. Also works with forex pairs (e.g. `EURUSD`).

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `from` (DateTimeImmutable) - Start date
- `to` (DateTimeImmutable) - End date

**Return Values:** `iterable<HistoricalPriceEodLight>`
- `symbol` - Ticker symbol
- `date` - Date
- `price` - Closing price
- `volume` - Trading volume

**Note:** The API returns at most 5000 records per request; the client automatically issues follow-up requests to cover the entire date range.

**API endpoint:** `https://financialmodelingprep.com/stable/historical-price-eod/light`

---

### `historicalChart()`

**Purpose:** Retrieve historical intraday price data with various time intervals.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `interval` (TimeInterval) - Time interval (1min, 5min, 15min, 30min, 1hour, 4hour)
- `from` (DateTimeImmutable) - Start date
- `to` (DateTimeImmutable) - End date

**Return Values:** `iterable<HistoricalChart>`
- `date` - Date and time
- `open` - Opening price
- `low` - Lowest price
- `high` - Highest price
- `close` - Closing price
- `volume` - Trading volume (float for cryptocurrencies and some intraday bars)

**API endpoint:** `https://financialmodelingprep.com/stable/historical-chart/{interval}`

---

### `historicalMarketCapitalization()`

**Purpose:** Retrieve the daily market capitalization of a symbol in a given time period, ordered from the newest to the oldest day. Works for stocks, ETFs and cryptocurrencies.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `from` (DateTimeImmutable) - Start date
- `to` (DateTimeImmutable) - End date

**Return Values:** `iterable<MarketCapitalization>`
- `symbol` - Ticker symbol
- `date` - Date
- `marketCap` - Market capitalization in the currency the symbol is traded in

**Note:** The API returns at most 5000 records per request; the client automatically issues follow-up requests to cover the entire date range.

**API endpoint:** `https://financialmodelingprep.com/stable/historical-market-capitalization`

---

### `marketCapitalizationBatch()`

**Purpose:** Retrieve the latest market capitalization of several symbols at once. A symbol unknown to the API is left out of the result. The client splits a long list into several requests automatically, an empty list sends no request.

**Availability:** Worldwide

**Parameters:**
- `symbols` (list<string>) - Ticker symbols

**Return Values:** `iterable<MarketCapitalization>`
- `symbol` - Ticker symbol
- `date` - Date of the market capitalization
- `marketCap` - Market capitalization in the currency the symbol is traded in, 0 for indexes

**API endpoint:** `https://financialmodelingprep.com/stable/market-capitalization-batch`

---

## Financial Metrics and Ratios

### `keyMetrics()`

**Purpose:** Retrieve key financial metrics for a specific company.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `limit` (int, default: 80) - Maximum number of records
- `period` (PeriodQuery, default: Annual) - Period

**Return Values:** `iterable<KeyMetrics>`
- `symbol` - Ticker symbol
- `date` - Date
- `fiscalYear` - Fiscal year
- `period` - Period
- `reportedCurrency` - Reported currency
- `marketCap` - Market capitalization
- `enterpriseValue` - Enterprise value
- `evToSales` - EV to sales ratio
- `evToOperatingCashFlow` - EV to operating cash flow ratio
- `evToFreeCashFlow` - EV to free cash flow ratio
- `evToEBITDA` - EV to EBITDA ratio
- `netDebtToEBITDA` - Net debt to EBITDA ratio
- `currentRatio` - Current ratio
- `incomeQuality` - Income quality
- `grahamNumber` - Graham number
- `grahamNetNet` - Graham net-net
- `taxBurden` - Tax burden
- `interestBurden` - Interest burden
- `workingCapital` - Working capital
- `investedCapital` - Invested capital, rounded to a whole number (FMP computes it with a fraction for some symbols, NXE)
- `returnOnAssets` - Return on assets (ROA)
- `operatingReturnOnAssets` - Operating return on assets
- `returnOnTangibleAssets` - Return on tangible assets
- `returnOnEquity` - Return on equity (ROE)
- `returnOnInvestedCapital` - Return on invested capital (ROIC)
- `returnOnCapitalEmployed` - Return on capital employed (ROCE)
- `earningsYield` - Earnings yield
- `freeCashFlowYield` - Free cash flow yield
- `capexToOperatingCashFlow` - Capex to operating cash flow ratio
- `capexToDepreciation` - Capex to depreciation ratio
- `capexToRevenue` - Capex to revenue ratio
- `salesGeneralAndAdministrativeToRevenue` - SG&A to revenue ratio
- `researchAndDevelopementToRevenue` - R&D to revenue ratio
- `stockBasedCompensationToRevenue` - Stock-based compensation to revenue ratio
- `intangiblesToTotalAssets` - Intangibles to total assets ratio
- `averageReceivables` - Average receivables
- `averagePayables` - Average payables
- `averageInventory` - Average inventory
- `daysOfSalesOutstanding` - Days sales outstanding (DSO)
- `daysOfPayablesOutstanding` - Days payables outstanding (DPO)
- `daysOfInventoryOutstanding` - Days inventory outstanding (DIO)
- `operatingCycle` - Operating cycle
- `cashConversionCycle` - Cash conversion cycle
- `freeCashFlowToEquity` - Free cash flow to equity
- `freeCashFlowToFirm` - Free cash flow to firm
- `tangibleAssetValue` - Tangible asset value, rounded to a whole number (FMP computes it with a fraction for some symbols, NXE)
- `netCurrentAssetValue` - Net current asset value

**API endpoint:** `https://financialmodelingprep.com/stable/key-metrics`

---

### `keyMetricsTtm()`

**Purpose:** Retrieve key metrics TTM (Trailing Twelve Months) for a specific symbol.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol

**Return Values:** `iterable<KeyMetricsTtm>` (same structure as `keyMetrics()`)

**API endpoint:** `https://financialmodelingprep.com/stable/key-metrics-ttm`

---

### `keyMetricsTtmBulk()`

**Purpose:** Bulk retrieval of key metrics TTM for all companies.

**Availability:** Worldwide

**Parameters:** None

**Return Values:** `iterable<KeyMetricsTtm>` (same structure as `keyMetrics()`)

**API endpoint:** `https://financialmodelingprep.com/stable/key-metrics-ttm-bulk`

---

### `ratios()`

**Purpose:** Retrieve financial ratios for a specific company.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `limit` (int, default: 80) - Maximum number of records
- `period` (PeriodQuery, default: Annual) - Period

**Return Values:** `iterable<Ratios>`
- `symbol` - Ticker symbol
- `date` - Date
- `fiscalYear` - Fiscal year
- `period` - Period
- `reportedCurrency` - Reported currency
- `grossProfitMargin` - Gross profit margin
- `ebitMargin` - EBIT margin
- `ebitdaMargin` - EBITDA margin
- `operatingProfitMargin` - Operating profit margin
- `pretaxProfitMargin` - Pretax profit margin
- `continuousOperationsProfitMargin` - Continuous operations profit margin
- `netProfitMargin` - Net profit margin
- `bottomLineProfitMargin` - Bottom line profit margin
- `receivablesTurnover` - Receivables turnover
- `payablesTurnover` - Payables turnover
- `inventoryTurnover` - Inventory turnover
- `fixedAssetTurnover` - Fixed asset turnover
- `assetTurnover` - Asset turnover
- `currentRatio` - Current ratio
- `quickRatio` - Quick ratio
- `solvencyRatio` - Solvency ratio
- `cashRatio` - Cash ratio
- `priceToEarningsRatio` - Price to earnings ratio (P/E)
- `priceToEarningsGrowthRatio` - Price to earnings growth ratio (PEG)
- `forwardPriceToEarningsGrowthRatio` - Forward price to earnings growth ratio
- `priceToEarningsDilutedRatio` - Price to diluted earnings ratio
- `priceToEarningsDilutedGrowthRatio` - Price to diluted earnings growth ratio
- `priceToBookRatio` - Price to book ratio (P/B)
- `priceToSalesRatio` - Price to sales ratio (P/S)
- `priceToFreeCashFlowRatio` - Price to free cash flow ratio
- `priceToOperatingCashFlowRatio` - Price to operating cash flow ratio
- `debtToAssetsRatio` - Debt to assets ratio
- `debtToEquityRatio` - Debt to equity ratio
- `debtToCapitalRatio` - Debt to capital ratio
- `longTermDebtToCapitalRatio` - Long-term debt to capital ratio
- `financialLeverageRatio` - Financial leverage ratio
- `workingCapitalTurnoverRatio` - Working capital turnover ratio
- `operatingCashFlowRatio` - Operating cash flow ratio
- `operatingCashFlowSalesRatio` - Operating cash flow sales ratio
- `freeCashFlowOperatingCashFlowRatio` - Free cash flow to operating cash flow ratio
- `debtServiceCoverageRatio` - Debt service coverage ratio
- `interestCoverageRatio` - Interest coverage ratio
- `shortTermOperatingCashFlowCoverageRatio` - Short-term operating cash flow coverage ratio
- `operatingCashFlowCoverageRatio` - Operating cash flow coverage ratio
- `capitalExpenditureCoverageRatio` - Capital expenditure coverage ratio
- `dividendPaidAndCapexCoverageRatio` - Dividend paid and capex coverage ratio
- `dividendPayoutRatio` - Dividend payout ratio
- `dividendYield` - Dividend yield
- `dividendYieldPercentage` - Dividend yield percentage
- `revenuePerShare` - Revenue per share
- `netIncomePerShare` - Net income per share
- `interestDebtPerShare` - Interest debt per share
- `cashPerShare` - Cash per share
- `bookValuePerShare` - Book value per share
- `tangibleBookValuePerShare` - Tangible book value per share
- `shareholdersEquityPerShare` - Shareholders equity per share
- `operatingCashFlowPerShare` - Operating cash flow per share
- `capexPerShare` - Capex per share
- `freeCashFlowPerShare` - Free cash flow per share
- `netIncomePerEBT` - Net income per EBT
- `ebtPerEbit` - EBT per EBIT
- `priceToFairValue` - Price to fair value
- `debtToMarketCap` - Debt to market cap
- `effectiveTaxRate` - Effective tax rate
- `enterpriseValueMultiple` - Enterprise value multiple
- `dividendPerShare` - Dividend per share

**API endpoint:** `https://financialmodelingprep.com/stable/ratios`

---

### `ratiosTtm()`

**Purpose:** Retrieve financial ratios TTM (trailing twelve months) for a specific symbol.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol

**Return Values:** `iterable<RatiosTtm>` (same structure as `ratios()`)

**API endpoint:** `https://financialmodelingprep.com/stable/ratios-ttm`

---

### `ratiosTtmBulk()`

**Purpose:** Bulk retrieval of financial ratios TTM for all companies.

**Availability:** Worldwide

**Parameters:** None

**Return Values:** `iterable<RatiosTtm>` (same structure as `ratios()`)

**API endpoint:** `https://financialmodelingprep.com/stable/ratios-ttm-bulk`

---

## Valuation and Analyst Sentiment

### `priceTargetConsensus()`

**Purpose:** Retrieve the consensus analyst price target for a specific company. Only available for symbols with analyst coverage; foreign listings and ETFs typically return no data.

**Availability:** US-listed symbols only, ADRs of foreign companies included

**Parameters:**
- `symbol` (string) - Ticker symbol

**Return Values:** `PriceTargetConsensus|null` (`null` when the symbol has no analyst coverage)
- `symbol` - Ticker symbol
- `targetHigh` - Highest analyst price target
- `targetLow` - Lowest analyst price target
- `targetConsensus` - Average analyst price target
- `targetMedian` - Median analyst price target

**API endpoint:** `https://financialmodelingprep.com/stable/price-target-consensus`

---

### `priceTargetSummary()`

**Purpose:** Retrieve the number and the average of the analyst price targets published for a specific company in the last month, quarter, year and overall. Only available for symbols with analyst coverage; foreign listings and ETFs typically return no data.

**Availability:** US-listed symbols only, ADRs of foreign companies included

**Parameters:**
- `symbol` (string) - Ticker symbol

**Return Values:** `PriceTargetSummary|null` (`null` when the symbol has no analyst coverage)
- `symbol` - Ticker symbol
- `lastMonthCount` - Number of price targets published in the last month
- `lastMonthAvgPriceTarget` - Average price target of the last month, 0 when none was published
- `lastQuarterCount` - Number of price targets published in the last quarter
- `lastQuarterAvgPriceTarget` - Average price target of the last quarter, 0 when none was published
- `lastYearCount` - Number of price targets published in the last year
- `lastYearAvgPriceTarget` - Average price target of the last year, 0 when none was published
- `allTimeCount` - Number of all recorded price targets
- `allTimeAvgPriceTarget` - Average of all recorded price targets
- `publishers` - Names of the news sources the price targets were collected from (`list<non-empty-string>`), may be empty. The API returns it as a JSON document wrapped in a string, the client decodes it

**API endpoint:** `https://financialmodelingprep.com/stable/price-target-summary`

---

### `priceTargetSummaryBulk()`

**Purpose:** Bulk retrieval of price target summaries for all symbols with analyst coverage (about 5 300 symbols).

**Availability:** US-listed symbols only, ADRs of foreign companies included

**Parameters:** None

**Return Values:** `iterable<PriceTargetSummary>` (same structure as `priceTargetSummary()`)

**API endpoint:** `https://financialmodelingprep.com/stable/price-target-summary-bulk`

---

### `priceTargetNews()`

**Purpose:** Retrieve the individual analyst price targets of a specific company together with the news they were published in, ordered from the newest to the oldest. The endpoint is not listed in the FMP docs.

**Availability:** US-listed symbols only, ADRs of foreign companies included

**Parameters:**
- `symbol` (string) - Ticker symbol
- `page` (int) - Page number, starting at 0
- `limit` (int|null) - Maximum number of records per page (1-100), `null` uses the API default of 10

**Return Values:** `iterable<PriceTargetNews>`
- `symbol` - Ticker symbol
- `publishedDate` - Date and time of publication in UTC (for example `2026-10-05T13:32:00.000Z`)
- `newsURL` - Link to the news
- `newsTitle` - Title of the news, `null` for some older records
- `analystName` - Name of the analyst, empty or `null` when the news does not name the analyst
- `priceTarget` - Price target as published
- `adjPriceTarget` - Price target adjusted for later stock splits
- `priceWhenPosted` - Stock price at the time of publication, adjusted for later stock splits
- `newsPublisher` - Name of the publisher (for example StreetInsider, TheFly, Benzinga)
- `newsBaseURL` - Domain of the publisher
- `analystCompany` - Brokerage or research firm of the analyst

**API endpoint:** `https://financialmodelingprep.com/stable/price-target-news`

---

### `priceTargetLatestNews()`

**Purpose:** Retrieve the individual analyst price targets across all symbols together with the news they were published in, ordered from the newest to the oldest. The endpoint is not listed in the FMP docs.

**Availability:** US-listed symbols only, ADRs of foreign companies included

**Parameters:**
- `page` (int) - Page number (0-100), a higher page is rejected by the API with HTTP 400
- `limit` (int|null) - Maximum number of records per page (1-1000), `null` uses the API default of 10

**Return Values:** `iterable<PriceTargetNews>` (same structure as `priceTargetNews()`)

**API endpoint:** `https://financialmodelingprep.com/stable/price-target-latest-news`

---

### `discountedCashFlow()`

**Purpose:** Retrieve the discounted cash flow valuation for a specific company together with the current stock price. Available for companies with financial statements; ETFs and indexes return no data.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol

**Return Values:** `DiscountedCashFlow|null` (`null` when no valuation is available)
- `symbol` - Ticker symbol
- `date` - Valuation date
- `dcf` - Discounted cash flow value per share
- `stockPrice` - Current stock price (returned by the API under the `Stock Price` key)

**API endpoint:** `https://financialmodelingprep.com/stable/discounted-cash-flow`

---

### `discountedCashFlowBulk()`

**Purpose:** Bulk retrieval of the discounted cash flow valuations for all companies. About 5 % of the rows have no valuation (`dcf` is `null`), nearly all of them are dated 2025 or earlier.

**Availability:** Worldwide

**Parameters:** None

**Return Values:** `iterable<DiscountedCashFlow>` (same structure as `discountedCashFlow()`)
- `symbol` - Ticker symbol
- `date` - Valuation date
- `dcf` - Discounted cash flow value per share, `null` when no valuation is available
- `stockPrice` - Current stock price (returned by the API under the `Stock Price` key)

**API endpoint:** `https://financialmodelingprep.com/stable/dcf-bulk`

---

### `gradesConsensus()`

**Purpose:** Retrieve the distribution of analyst ratings for a specific company together with the resulting consensus rating.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol

**Return Values:** `GradesConsensus|null` (`null` when the symbol has no analyst coverage)
- `symbol` - Ticker symbol
- `strongBuy` - Number of strong buy ratings
- `buy` - Number of buy ratings
- `hold` - Number of hold ratings
- `sell` - Number of sell ratings
- `strongSell` - Number of strong sell ratings
- `consensus` - Resulting consensus rating (for example Buy, Hold, Sell)

**API endpoint:** `https://financialmodelingprep.com/stable/grades-consensus`

---

### `gradesConsensusBulk()`

**Purpose:** Bulk retrieval of the analyst rating distribution and the resulting consensus rating for all symbols with analyst coverage (about 13 400 symbols). The API serves the bulk variant of `gradesConsensus()` under the upgrades-downgrades name.

**Availability:** Worldwide

**Parameters:** None

**Return Values:** `iterable<GradesConsensus>` (same structure as `gradesConsensus()`)

**API endpoint:** `https://financialmodelingprep.com/stable/upgrades-downgrades-consensus-bulk`

---

### `grades()`

**Purpose:** Retrieve individual analyst rating actions for a specific company, ordered from the newest to the oldest. Without a limit the endpoint returns the full history (AAPL currently returns 1794 records), so passing a limit is recommended.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `limit` (int|null) - Maximum number of records, `null` uses the API default

**Return Values:** `iterable<Grade>`
- `symbol` - Ticker symbol
- `date` - Date of the rating action
- `gradingCompany` - Name of the brokerage or research firm
- `previousGrade` - Rating before the action, `null` when FMP sends none (META, November 2026)
- `newGrade` - Rating after the action
- `action` - Type of the action (`maintain`, `upgrade`, `downgrade`)

**API endpoint:** `https://financialmodelingprep.com/stable/grades`

---

### `gradesHistorical()`

**Purpose:** Retrieve monthly snapshots of the analyst rating distribution for a specific company, ordered from the newest to the oldest. Without a limit the endpoint returns the full history (AAPL currently returns 94 monthly records back to December 2018).

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `limit` (int|null) - Maximum number of records, `null` returns the full history

**Return Values:** `iterable<GradesHistorical>`
- `symbol` - Ticker symbol
- `date` - First day of the month the snapshot belongs to
- `analystRatingsStrongBuy` - Number of strong buy ratings
- `analystRatingsBuy` - Number of buy ratings
- `analystRatingsHold` - Number of hold ratings
- `analystRatingsSell` - Number of sell ratings
- `analystRatingsStrongSell` - Number of strong sell ratings

**API endpoint:** `https://financialmodelingprep.com/stable/grades-historical`

---

### `gradesNews()`

**Purpose:** Retrieve the rating actions of a specific company together with the news they were published in, ordered from the newest to the oldest. Unlike `grades()` it carries the link to the news and the stock price at the time of publication. The endpoint is not listed in the FMP docs.

**Availability:** US-listed symbols only, ADRs of foreign companies included

**Parameters:**
- `symbol` (string) - Ticker symbol
- `page` (int) - Page number, starting at 0
- `limit` (int|null) - Maximum number of records per page (1-100), `null` uses the API default of a single record

**Return Values:** `iterable<GradeNews>`
- `symbol` - Ticker symbol
- `publishedDate` - Date and time of publication in UTC (for example `2026-10-05T14:19:56.000Z`)
- `newsURL` - Link to the news
- `newsTitle` - Title of the news
- `newsBaseURL` - Domain of the publisher
- `newsPublisher` - Name of the publisher (for example TheFly, StreetInsider)
- `newGrade` - Rating after the action
- `previousGrade` - Rating before the action, `null` when the news does not state it (for example for an initiation)
- `gradingCompany` - Name of the brokerage or research firm
- `action` - Type of the action (`upgrade`, `downgrade`, `hold`, `initialise`)
- `priceWhenPosted` - Stock price at the time of publication

**API endpoint:** `https://financialmodelingprep.com/stable/grades-news`

---

### `gradesLatestNews()`

**Purpose:** Retrieve the rating actions across all symbols together with the news they were published in, ordered from the newest to the oldest. The endpoint is not listed in the FMP docs.

**Availability:** US-listed symbols only, ADRs of foreign companies included

**Parameters:**
- `page` (int) - Page number (0-100), a higher page is rejected by the API with HTTP 400
- `limit` (int|null) - Maximum number of records per page (1-1000), `null` uses the API default of 10

**Return Values:** `iterable<GradeNews>` (same structure as `gradesNews()`)

**API endpoint:** `https://financialmodelingprep.com/stable/grades-latest-news`

---

## Ownership and Insider Activity

### `insiderTrades()`

**Purpose:** Retrieve insider transactions reported to the SEC on forms 3, 4 and 5 for a specific company, ordered from the newest to the oldest filing. Only available for SEC registrants, foreign listings return no data.

**Availability:** US-listed symbols whose insiders file forms 3, 4 and 5 with the SEC. Foreign issuers listed in the US return data from 2026 on (for example TSM, TM, BABA, SPOT) or no data at all (for example ASML, NVO, RY)

**Parameters:**
- `symbol` (string) - Ticker symbol
- `page` (int) - Page number, starting at 0
- `limit` (int|null) - Maximum number of records per page, `null` uses the API default

**Return Values:** `iterable<InsiderTrade>`
- `symbol` - Ticker symbol
- `filingDate` - Date the form was filed
- `transactionDate` - Date of the transaction
- `reportingCik` - CIK of the reporting insider
- `companyCik` - CIK of the company
- `transactionType` - Transaction code (for example S-Sale, A-Award, M-Exempt, F-InKind, G-Gift, C-Conversion, J-Other), empty for form 3
- `securitiesOwned` - Securities owned after the transaction, `null` for some form 3 filings of derivative securities (e.g. convertible notes)
- `reportingName` - Name of the reporting insider
- `typeOfOwner` - Relationship to the company (for example "officer: CFO", "director"), `null` for a filing FMP sends without its transaction fields (GETYQ, ARCC)
- `acquisitionOrDisposition` - A for acquisition, D for disposition, empty for form 3, `null` for a filing FMP sends without its transaction fields (GETYQ, ARCC)
- `directOrIndirect` - D for direct, I for indirect ownership, `null` for some filings without a transaction (e.g. form 3)
- `formType` - SEC form type (3, 4, 5)
- `securitiesTransacted` - Number of securities transacted, `null` for a filing FMP sends without its transaction fields (GETYQ, ARCC)
- `price` - Transaction price per security, 0 for awards and gifts, `null` for a filing FMP sends without a price (RDNW) or without its transaction fields
- `securityName` - Name of the security (for example Common Stock, Restricted Stock Unit), `null` for a filing FMP sends without its transaction fields (GETYQ, ARCC)
- `url` - Link to the filing on the SEC website

**API endpoint:** `https://financialmodelingprep.com/stable/insider-trading/search`

---

### `insiderTradeStatistics()`

**Purpose:** Retrieve insider transactions of a specific company aggregated per calendar quarter, ordered from the newest to the oldest quarter. The endpoint always returns the full history (AAPL currently returns 94 quarters back to 2003). Only available for SEC registrants, foreign listings return no data.

**Availability:** US-listed symbols whose insiders file forms 3, 4 and 5 with the SEC. Foreign issuers listed in the US return data from 2026 on (for example TSM, TM, BABA, SPOT) or no data at all (for example ASML, NVO, RY)

**Parameters:**
- `symbol` (string) - Ticker symbol

**Return Values:** `iterable<InsiderTradeStatistics>`
- `symbol` - Ticker symbol
- `cik` - CIK of the company
- `year` - Calendar year of the transactions
- `quarter` - Calendar quarter of the transactions (1-4)
- `acquiredTransactions` - Number of transactions in which securities were acquired (acquisition code A)
- `disposedTransactions` - Number of transactions in which securities were disposed of (disposition code D)
- `acquiredDisposedRatio` - `acquiredTransactions` divided by `disposedTransactions`, 0 when the quarter has no disposition
- `totalAcquired` - Number of securities acquired, fractional for some filings
- `totalDisposed` - Number of securities disposed of, fractional for some filings
- `averageAcquired` - Average number of securities per acquisition
- `averageDisposed` - Average number of securities per disposition
- `totalPurchases` - Number of open market purchases (transaction type P-Purchase)
- `totalSales` - Number of open market sales (transaction type S-Sale)

**API endpoint:** `https://financialmodelingprep.com/stable/insider-trading/statistics`

---

### `insiderTradesLatest()`

**Purpose:** Retrieve the insider transactions across all symbols, ordered from the newest to the oldest filing. Use `from` to fetch only the transactions filed since the last run.

**Availability:** US-listed symbols whose insiders file forms 3, 4 and 5 with the SEC

**Parameters:**
- `page` (int) - Page number (0-100), a higher page is rejected by the API with HTTP 400
- `limit` (int|null) - Maximum number of records per page (1-1000), `null` uses the API default of 100
- `from` (DateTimeImmutable|null) - Return only the transactions filed on this date or later, sent to the API as the `date` parameter

**Return Values:** `iterable<InsiderTrade>` (same structure as `insiderTrades()`)

**API endpoint:** `https://financialmodelingprep.com/stable/insider-trading/latest`

---

### `senateTrades()`

**Purpose:** Retrieve trades in a specific company disclosed by U.S. senators, ordered from the newest to the oldest disclosure.

**Availability:** US-listed symbols only, ADRs of foreign companies included

**Parameters:**
- `symbol` (string) - Ticker symbol
- `limit` (int|null) - Maximum number of records, `null` uses the API default

**Return Values:** `iterable<SenateTrade>`
- `symbol` - Ticker symbol
- `senateID` - Bioguide identifier of the senator, `null` for senators no longer in office
- `disclosureDate` - Date the transaction was disclosed
- `transactionDate` - Date of the transaction
- `firstName` - First name of the senator
- `lastName` - Last name of the senator
- `office` - Office name as reported in the disclosure
- `district` - Two letter state code, may be empty
- `owner` - Owner of the assets (Self, Spouse, Joint, Child), may be empty
- `assetDescription` - Description of the traded asset
- `assetType` - Type of the asset (for example Stock, Stock Option, ETF, Corporate Bond)
- `type` - Type of the transaction (for example Purchase, Sale, Sale (Full), Sale (Partial))
- `amount` - Reported value range (for example "$15,001 - $50,000")
- `comment` - Comment from the disclosure, may be empty or "--"
- `link` - Link to the disclosure on efdsearch.senate.gov
- `capitalGainsOver200USD` - Whether capital gains exceeded 200 USD, returned by the API as the string "True" or "False"

**API endpoint:** `https://financialmodelingprep.com/stable/senate-trades`

---

### `senateTradesLatest()`

**Purpose:** Retrieve the trades disclosed by U.S. senators across all assets, ordered from the newest to the oldest disclosure. Unlike `senateTrades()` the feed also contains assets without a ticker symbol (funds, partnerships, municipal bonds), roughly 3 of 10 sampled records, and does not return the capital gains flag.

**Availability:** US-listed symbols only, ADRs of foreign companies included

**Parameters:**
- `page` (int) - Page number (0-100), a higher page is rejected by the API with HTTP 400
- `limit` (int|null) - Maximum number of records per page (1-250), `null` uses the API default of 100

**Return Values:** `iterable<LatestSenateTrade>`
- `symbol` - Ticker symbol, empty for assets without one
- `senateID` - Bioguide identifier of the senator
- `disclosureDate` - Date the transaction was disclosed
- `transactionDate` - Date of the transaction
- `firstName` - First name of the senator
- `lastName` - Last name of the senator
- `office` - Office name as reported in the disclosure
- `district` - Two letter state code, may be empty
- `owner` - Owner of the assets (Self, Spouse, Joint, Child), may be empty
- `assetDescription` - Description of the traded asset
- `assetType` - Type of the asset (for example Stock, Stock Option, Other), may be empty
- `type` - Type of the transaction (for example Purchase, Sale, Sale (Full), Sale (Partial), Exchange)
- `amount` - Reported value range (for example "$15,001 - $50,000")
- `comment` - Comment from the disclosure, may be empty
- `link` - Link to the disclosure on efdsearch.senate.gov

**API endpoint:** `https://financialmodelingprep.com/stable/senate-latest`

---

### `houseTrades()`

**Purpose:** Retrieve trades in a specific company disclosed by members of the U.S. House of Representatives, ordered from the newest to the oldest disclosure.

**Availability:** US-listed symbols only, ADRs of foreign companies included

**Parameters:**
- `symbol` (string) - Ticker symbol
- `page` (int) - Page number (0-100), a higher page is rejected by the API with HTTP 400
- `limit` (int|null) - Maximum number of records per page (1-250), `null` uses the API default of 100

**Return Values:** `iterable<HouseTrade>`
- `symbol` - Ticker symbol
- `senateID` - Bioguide identifier of the representative, the API reuses the field name of the Senate endpoints
- `disclosureDate` - Date the transaction was disclosed
- `transactionDate` - Date of the transaction
- `firstName` - First name of the representative
- `lastName` - Last name of the representative
- `office` - Office name as reported in the disclosure
- `district` - State code followed by the number of the district (for example CA17), may be empty
- `owner` - Owner of the assets (Self, Spouse, Joint, Dependent), may be empty
- `assetDescription` - Description of the traded asset
- `assetType` - Type of the asset (for example Stock, Stock Option)
- `type` - Type of the transaction (for example Purchase, Sale, Sale (Full), Sale (Partial), Exchange)
- `amount` - Reported value range (for example "$15,001 - $50,000")
- `capitalGainsOver200USD` - Whether capital gains exceeded 200 USD, returned by the API as the string "True" or "False"
- `comment` - Comment from the disclosure, mostly empty
- `link` - Link to the disclosure on disclosures-clerk.house.gov

**API endpoint:** `https://financialmodelingprep.com/stable/house-trades`

---

### `houseTradesLatest()`

**Purpose:** Retrieve the trades disclosed by members of the U.S. House of Representatives across all assets, ordered from the newest to the oldest disclosure. Unlike `houseTrades()` the feed also contains assets without a ticker symbol (government securities, corporate bonds, municipal securities and other assets), 60 of the 1000 sampled records.

**Availability:** US-listed symbols only, ADRs of foreign companies included

**Parameters:**
- `page` (int) - Page number (0-100), a higher page is rejected by the API with HTTP 400
- `limit` (int|null) - Maximum number of records per page (1-250), `null` uses the API default of 100

**Return Values:** `iterable<LatestHouseTrade>`
- `symbol` - Ticker symbol, empty for assets without one
- `senateID` - Bioguide identifier of the representative, the API reuses the field name of the Senate endpoints
- `disclosureDate` - Date the transaction was disclosed
- `transactionDate` - Date of the transaction
- `firstName` - First name of the representative
- `lastName` - Last name of the representative
- `office` - Office name as reported in the disclosure
- `district` - State code followed by the number of the district (for example CA17), may be empty
- `owner` - Owner of the assets (Self, Spouse, Joint, Dependent), may be empty
- `assetDescription` - Description of the traded asset
- `assetType` - Type of the asset (for example Stock, Stock Option, REIT, Government Securities, Corporate Bond), may be empty
- `type` - Type of the transaction (for example Purchase, Sale, Sale (Full), Sale (Partial), Exchange)
- `amount` - Reported value range (for example "$15,001 - $50,000")
- `capitalGainsOver200USD` - Whether capital gains exceeded 200 USD, returned by the API as the string "True" or "False"
- `comment` - Comment from the disclosure, mostly empty
- `link` - Link to the disclosure on disclosures-clerk.house.gov

**API endpoint:** `https://financialmodelingprep.com/stable/house-latest`

---

### `institutionalPositionsSummary()`

**Purpose:** Retrieve the institutional ownership of a specific company aggregated from the 13F filings of a single calendar quarter. Institutions file within 45 days after the end of a quarter, so the latest quarter is empty or incomplete until then. Only available for securities reported on 13F, foreign listings return no data. Requires the Ultimate or Enterprise FMP plan.

**Availability:** US-listed symbols only, ADRs of foreign companies included

Properties prefixed with `last` hold the value of the previous quarter, properties suffixed with `Change` the difference between the two quarters.

**Parameters:**
- `symbol` (string) - Ticker symbol
- `year` (int) - Calendar year
- `quarter` (int) - Calendar quarter (1-4)

**Return Values:** `InstitutionalPositionsSummary|null` (`null` when no filing covers the given quarter)
- `symbol` - Ticker symbol
- `cik` - CIK of the company
- `date` - Last day of the reported quarter
- `investorsHolding` - Number of institutions holding the security
- `lastInvestorsHolding` - Number of institutions holding the security in the previous quarter
- `investorsHoldingChange` - Change in the number of institutions holding the security
- `numberOf13Fshares` - Number of shares held by institutions
- `lastNumberOf13Fshares` - Number of shares held by institutions in the previous quarter
- `numberOf13FsharesChange` - Change in the number of shares held by institutions
- `totalInvested` - Market value of the institutional positions
- `lastTotalInvested` - Market value of the institutional positions in the previous quarter
- `totalInvestedChange` - Change in the market value of the institutional positions
- `ownershipPercent` - Share of the company held by institutions in percent
- `lastOwnershipPercent` - Share of the company held by institutions in the previous quarter in percent
- `ownershipPercentChange` - Change of the institutional ownership in percentage points
- `newPositions` - Number of institutions that opened a position
- `lastNewPositions` - Number of institutions that opened a position in the previous quarter
- `newPositionsChange` - Change in the number of opened positions
- `increasedPositions` - Number of institutions that increased their position
- `lastIncreasedPositions` - Number of institutions that increased their position in the previous quarter
- `increasedPositionsChange` - Change in the number of increased positions
- `closedPositions` - Number of institutions that closed their position
- `lastClosedPositions` - Number of institutions that closed their position in the previous quarter
- `closedPositionsChange` - Change in the number of closed positions
- `reducedPositions` - Number of institutions that reduced their position
- `lastReducedPositions` - Number of institutions that reduced their position in the previous quarter
- `reducedPositionsChange` - Change in the number of reduced positions
- `totalCalls` - Number of shares under call option positions
- `lastTotalCalls` - Number of shares under call option positions in the previous quarter
- `totalCallsChange` - Change in the number of shares under call option positions
- `totalPuts` - Number of shares under put option positions
- `lastTotalPuts` - Number of shares under put option positions in the previous quarter
- `totalPutsChange` - Change in the number of shares under put option positions
- `putCallRatio` - `totalPuts` divided by `totalCalls`
- `lastPutCallRatio` - Put/call ratio of the previous quarter
- `putCallRatioChange` - Difference between the two put/call ratios multiplied by 100

**API endpoint:** `https://financialmodelingprep.com/stable/institutional-ownership/symbol-positions-summary`

---

### `institutionalHolders()`

**Purpose:** Retrieve the institutional holders of a specific company from the 13F filings of a single calendar quarter, ordered from the largest number of shares held to the smallest. Option positions are returned as separate records next to the stock position of the same holder. Requires the Ultimate or Enterprise FMP plan.

**Availability:** US-listed symbols only, ADRs of foreign companies included

Properties prefixed with `last` hold the value of the previous quarter, properties prefixed with `changeIn` the difference between the two quarters.

**Parameters:**
- `symbol` (string) - Ticker symbol
- `year` (int) - Calendar year
- `quarter` (int) - Calendar quarter (1-4)
- `page` (int) - Page number, starting at 0
- `limit` (int|null) - Maximum number of records per page (1-100), `null` uses the API default of 10

**Return Values:** `iterable<InstitutionalHolder>`
- `date` - Last day of the reported quarter
- `cik` - CIK of the holder
- `filingDate` - Date the 13F filing was filed
- `investorName` - Name of the holder
- `symbol` - Ticker symbol
- `securityName` - Name of the security as reported in the filing
- `typeOfSecurity` - Class of the security as reported in the filing (for example COM)
- `securityCusip` - CUSIP of the security
- `sharesType` - SH for shares, PRN for a principal amount
- `putCallShare` - Share for a stock position, PUT or CALL for an option position
- `investmentDiscretion` - Investment discretion (SOLE, DFND for shared-defined, OTR for other)
- `industryTitle` - SIC industry of the company, empty for securities without one (for example ETFs)
- `weight` - Share of the position in the portfolio of the holder in percent
- `lastWeight` - Portfolio weight in the previous quarter in percent
- `changeInWeight` - Change of the portfolio weight in percentage points
- `changeInWeightPercentage` - Relative change of the portfolio weight in percent
- `marketValue` - Market value of the position
- `lastMarketValue` - Market value of the position in the previous quarter
- `changeInMarketValue` - Change of the market value
- `changeInMarketValuePercentage` - Relative change of the market value in percent
- `sharesNumber` - Number of shares held
- `lastSharesNumber` - Number of shares held in the previous quarter
- `changeInSharesNumber` - Change in the number of shares held
- `changeInSharesNumberPercentage` - Relative change in the number of shares held in percent
- `quarterEndPrice` - Price of the security at the end of the quarter
- `avgPricePaid` - Average price the holder paid for the position
- `isNew` - Whether the position was opened in the quarter
- `isSoldOut` - Whether the position was closed in the quarter
- `ownership` - Share of the company held by the holder in percent
- `lastOwnership` - Share of the company held in the previous quarter in percent
- `changeInOwnership` - Change of the ownership in percentage points
- `changeInOwnershipPercentage` - Relative change of the ownership in percent
- `holdingPeriod` - Number of quarters the position has been held
- `firstAdded` - Last day of the quarter the position was first reported in
- `performance` - Gain or loss of the position over the quarter
- `performancePercentage` - Gain or loss of the position over the quarter in percent
- `lastPerformance` - Gain or loss of the position over the previous quarter
- `changeInPerformance` - Difference between the performance of the two quarters
- `isCountedForPerformance` - Whether the position is included in the performance of the holder

**API endpoint:** `https://financialmodelingprep.com/stable/institutional-ownership/extract-analytics/holder`

---

### `institutionalOwnershipLatest()`

**Purpose:** Retrieve the 13F filings of institutional investors filed with the SEC, ordered from the newest to the oldest. Each record is one filing of one investor, the positions it reports are not included. Requires the Ultimate or Enterprise FMP plan.

**Availability:** Not company specific

**Parameters:**
- `page` (int) - Page number (0-100), a higher page is rejected by the API with HTTP 400
- `limit` (int|null) - Maximum number of records per page (1-1000), `null` uses the API default of 100

**Return Values:** `iterable<InstitutionalOwnershipFiling>`
- `cik` - CIK of the institutional investor
- `name` - Name of the institutional investor
- `date` - Last day of the reported quarter
- `filingDate` - Date the filing was filed, with a zeroed time part (for example `2026-10-05 00:00:00`)
- `acceptedDate` - Date and time the SEC accepted the filing (for example `2026-10-05 10:59:23`)
- `formType` - Form type (`13F-HR`, `13F-HR/A`, `13F-NT`, `13F-NT/A`)
- `link` - Index page of the filing on the SEC website
- `finalLink` - Primary document of the filing on the SEC website

**API endpoint:** `https://financialmodelingprep.com/stable/institutional-ownership/latest`

---

## Earning Call Transcripts

Requires the Ultimate or Enterprise FMP plan.

### `earningCallTranscriptDates()`

**Purpose:** Retrieve the quarters for which an earning call transcript is available for a specific company, ordered from the newest to the oldest. Use it to find the latest available transcript before calling `earningCallTranscript()`.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol

**Return Values:** `iterable<EarningCallTranscriptDate>`
- `quarter` - Fiscal quarter (1-4)
- `fiscalYear` - Fiscal year
- `date` - Date of the earning call
- `symbol` - Ticker symbol, returned only for some symbols (otherwise `null`)

**API endpoint:** `https://financialmodelingprep.com/stable/earning-call-transcript-dates`

---

### `earningCallTranscript()`

**Purpose:** Retrieve the full transcript of a single earning call.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol
- `year` (int) - Fiscal year
- `quarter` (int) - Fiscal quarter (1-4)

**Return Values:** `EarningCallTranscript|null` (`null` when no transcript exists for the given quarter)
- `symbol` - Ticker symbol
- `period` - Fiscal period (`Period` enum)
- `year` - Fiscal year
- `date` - Date of the earning call
- `content` - Full transcript text, prepared remarks and Q&A, speakers prefixed with their name, `null` when FMP lists the call without its text (UCTT, November 2026)

**API endpoint:** `https://financialmodelingprep.com/stable/earning-call-transcript`

---

### `earningCallTranscriptLatest()`

**Purpose:** Retrieve the earning calls with a transcript across all symbols, ordered from the newest to the oldest call. Use it to find new transcripts before calling `earningCallTranscript()`. A few records carry a date in the future.

**Availability:** Worldwide

**Parameters:**
- `page` (int) - Page number (0-100), a higher page is rejected by the API with HTTP 400
- `limit` (int|null) - Maximum number of records per page (1-100), `null` uses the API default of 100

**Return Values:** `iterable<LatestEarningCallTranscript>`
- `symbol` - Ticker symbol
- `period` - Fiscal period (`Period` enum, `Q1` to `Q4`)
- `fiscalYear` - Fiscal year
- `date` - Date of the earning call

**API endpoint:** `https://financialmodelingprep.com/stable/earning-call-transcript-latest`

---

## ETFs and Funds

### `etfList()`

**Purpose:** Retrieve the symbols and names of the ETFs covered by the API (15 684 records on 2026-10-13, about half of them listed outside the US).

**Availability:** Worldwide

**Parameters:** None

**Return Values:** `iterable<Etf>`
- `symbol` - Ticker symbol
- `name` - Name of the fund

**API endpoint:** `https://financialmodelingprep.com/stable/etf-list`

---

### `etfInfo()`

**Purpose:** Retrieve the profile of an ETF or a mutual fund. Funds that are no longer traded keep only a part of the record, the rest of it is `null`. Not every mutual fund is covered (VTSAX returns a profile, FXAIX does not).

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol of the fund

**Return Values:** `EtfInfo|null` (`null` when the symbol is not a covered fund)
- `symbol` - Ticker symbol
- `name` - Name of the fund
- `description` - Description of the fund, `null` or empty when not available
- `isin` - ISIN, `null` or empty when not available
- `assetClass` - Asset class (for example Equity, Fixed Income, Commodities), may be empty
- `securityCusip` - CUSIP, `null` or empty when not available
- `domicile` - Two letter country code of the domicile, `null` or empty when not available
- `website` - Website of the fund, `null` or empty when not available
- `etfCompany` - Issuer of the fund, `null` when not available
- `expenseRatio` - Expense ratio in percent (0.09 stands for 0.09 %), `null` when not available
- `assetsUnderManagement` - Assets under management in the currency of the net asset value, rounded to a whole number, `null` when not available
- `avgVolume` - Average daily volume
- `inceptionDate` - Inception date in the `Y-m-d` format, `null` when not available
- `nav` - Net asset value per share, `null` when not available
- `navCurrency` - Currency of the net asset value
- `holdingsCount` - Number of holdings, `null` when not available
- `isActivelyTrading` - Whether the fund is actively traded
- `updatedAt` - Date and time of the last update as an ISO 8601 timestamp
- `sectorsList` - Sector breakdown (`list<EtfSectorExposure>`), empty for funds without one, e.g. bond or commodity funds; every item holds `industry` (name of the sector) and `exposure` (share of the fund in percent)

**API endpoint:** `https://financialmodelingprep.com/stable/etf/info`

---

### `etfHoldings()`

**Purpose:** Retrieve the assets held by an ETF or a mutual fund, ordered from the largest to the smallest position. A broad bond fund returns thousands of records (BND over 16 000).

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol of the fund

**Return Values:** `iterable<EtfHolding>`
- `symbol` - Ticker symbol of the fund
- `asset` - Ticker symbol of the held asset, empty for assets without one, e.g. bonds or cash
- `name` - Name of the held asset
- `isin` - ISIN of the held asset, may be empty
- `securityCusip` - CUSIP of the held asset, may be empty
- `sharesNumber` - Number of shares held, the principal amount for bonds
- `weightPercentage` - Share of the fund in percent
- `marketValue` - Market value of the position in the currency of the fund
- `updatedAt` - Date and time of the last update in the `Y-m-d H:i:s` format

**API endpoint:** `https://financialmodelingprep.com/stable/etf/holdings`

---

### `etfHoldingsBulk()`

**Purpose:** Bulk retrieval of the assets held by every ETF and mutual fund (streaming large datasets). The API splits the data into parts, the client requests them one after another (`part=0`, `part=1`, ...) until the API rejects a part with HTTP 400. On 2026-10-13 the data had 4 parts of 190 to 397 MB (1.21 GB in total) with 10 856 748 positions of 21 984 funds, 5 496 funds in every part. The positions match the ones `etfHoldings()` returns for the same fund, but the positions of a fund are not ordered by weight. The positions of one fund follow each other, a fund is never split between two parts and the funds come roughly in the alphabetical order of their symbols. Funds whose holdings were last updated years ago are included (`lastUpdated` reaches back to 2023), and some records are malformed: 352 funds carry a symbol in a notation `etfList()` does not use (a placeholder such as ` -- `, a ticker written as `VWRA SW` or `CSPXx.CHI`), and 10 funds list the header of the issuer's file (`Security Description`, `Ticker`) as a position. Every part is a separate request to the bulk endpoints, which are rate limited and answer HTTP 429 when called too often, so one run costs five of them (the four parts and the rejected fifth one).

**Availability:** Worldwide

**Parameters:** None

**Return Values:** `iterable<EtfHoldingBulk>`
- `symbol` - Ticker symbol of the fund
- `asset` - Ticker symbol of the held asset, empty for assets without one, e.g. bonds or cash; occasionally a JSON object such as `{"symbol":"QBTC.TO","isin":"CA09175G1046","cusip":"09175G104"}`
- `name` - Name of the held asset, may be empty
- `isin` - ISIN of the held asset, may be empty; a few thousand positions hold another identifier, e.g. a CUSIP
- `cusip` - CUSIP of the held asset, may be empty (`securityCusip` of `etfHoldings()`); a few thousand positions hold another identifier, e.g. an ISIN or a SEDOL
- `sharesNumber` - Number of shares held, the principal amount for bonds, `null` when the API does not know it (`NaN` in the response)
- `weightPercentage` - Share of the fund in percent, `null` when the API does not know it (`NaN` in the response)
- `marketValue` - Market value of the position in the currency of the fund, `null` when the API does not know it (`NaN` in the response)
- `lastUpdated` - Date of the last update in the `Y-m-d` format (`updatedAt` of `etfHoldings()`, without the time)

**API endpoint:** `https://financialmodelingprep.com/stable/etf-holder-bulk`

---

### `etfSectorWeightings()`

**Purpose:** Retrieve the share of every sector in an ETF or a mutual fund. About a quarter of the sampled funds return no data.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol of the fund

**Return Values:** `iterable<EtfSectorWeighting>`
- `symbol` - Ticker symbol of the fund
- `sector` - Name of the sector, `Cash & Others` for the remainder
- `weightPercentage` - Share of the fund in percent

**API endpoint:** `https://financialmodelingprep.com/stable/etf/sector-weightings`

---

### `etfCountryWeightings()`

**Purpose:** Retrieve the share of every country in an ETF or a mutual fund. About a quarter of the sampled funds return no data. The API does not return the symbol of the fund.

**Availability:** Worldwide

**Parameters:**
- `symbol` (string) - Ticker symbol of the fund

**Return Values:** `iterable<EtfCountryWeighting>`
- `country` - Name of the country, `Other` for the remainder
- `weightPercentage` - Share of the fund in percent as a number, the API sends it as a string such as "97.7%"

**API endpoint:** `https://financialmodelingprep.com/stable/etf/country-weightings`
