<?php declare(strict_types = 1);

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Shredio\FmpClient\TypeSchema\WholeCount;
use Shredio\TypeSchema\Context\TypeContext;
use Shredio\TypeSchema\Conversion\ConversionStrategyFactory;
use Shredio\TypeSchema\Mapper\RegistryClassMapperProvider;

final class WholeCountTest extends TestCase
{

	/**
	 * @return iterable<string, array{mixed, mixed}>
	 */
	public static function valueProvider(): iterable
	{
		yield 'json float with a fraction is null' => [95.81, null];
		yield 'json negative float with a fraction is null' => [-3.5, null];
		yield 'json whole float is the integer' => [504.0, 504];
		yield 'json int is kept' => [504, 504];
		yield 'null is kept' => [null, null];
		yield 'string is kept' => ['95.81', '95.81'];
		yield 'float beyond 64-bit integer is kept' => [1.0E+20, 1.0E+20];
		yield 'infinity is kept' => [INF, INF];
	}

	#[DataProvider('valueProvider')]
	public function testFractionToNull(mixed $value, mixed $expected): void
	{
		$context = new TypeContext(ConversionStrategyFactory::lenient(), new RegistryClassMapperProvider([]));

		$this->assertSame($expected, WholeCount::fractionToNull($value, $context));
	}

}
