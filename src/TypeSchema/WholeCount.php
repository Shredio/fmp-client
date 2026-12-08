<?php declare(strict_types = 1);

namespace Shredio\FmpClient\TypeSchema;

use Shredio\TypeSchema\Context\TypeContext;

/**
 * A count, such as the holdings of a fund, is a whole number, yet FMP sometimes sends another figure in its place
 * (SBHI.AX: a holdingsCount of 95.54, then 95.81 a day later). A value with a fractional part is turned into null
 * instead of rejecting the whole payload; a whole float becomes the integer. Any other value is left untouched,
 * so it is still converted or rejected the usual way.
 */
final class WholeCount
{

	private const float MaxMagnitude = 2.0 ** 63;

	public static function fractionToNull(mixed $value, TypeContext $context): mixed
	{
		if (!is_float($value) || !is_finite($value) || abs($value) >= self::MaxMagnitude) {
			return $value;
		}

		return floor($value) === $value ? (int) $value : null;
	}

}
