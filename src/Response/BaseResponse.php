<?php

declare(strict_types=1);

namespace Hubipe\FinStat\Response;

use Consistence\ObjectPrototype;
use Consistence\Type\Type;
use Hubipe\FinStat\Exception\ParserException;

abstract class BaseResponse extends ObjectPrototype implements IResponse
{

	/** @var int */
	private $dailyLimitCurrent;

	/** @var int */
	private $dailyLimitMax;

	/** @var int */
	private $monthlyLimitCurrent;

	/** @var int */
	private $monthlyLimitMax;

	public function __construct(array $httpHeaders)
	{
		Type::checkType($httpHeaders, 'string:int:string[][]');

		$dailyLimitCurrentKey = $this->resolveHeaderKey($httpHeaders, 'Finstat-Daily-Limit-Current');
		$dailyLimitMaxKey = $this->resolveHeaderKey($httpHeaders, 'Finstat-Daily-Limit-Max');
		$monthlyLimitCurrentKey = $this->resolveHeaderKey($httpHeaders, 'Finstat-Monthly-Limit-Current');
		$monthlyLimitMaxKey = $this->resolveHeaderKey($httpHeaders, 'Finstat-Monthly-Limit-Max');

		if ($dailyLimitCurrentKey === null
			|| $dailyLimitMaxKey === null
			|| $monthlyLimitCurrentKey === null
			|| $monthlyLimitMaxKey === null) {
			throw new ParserException('FinStat response is missing limit headers.');
		}

		$this->dailyLimitCurrent = (int) $httpHeaders[$dailyLimitCurrentKey][0];
		$this->dailyLimitMax = (int) $httpHeaders[$dailyLimitMaxKey][0];
		$this->monthlyLimitCurrent = (int) $httpHeaders[$monthlyLimitCurrentKey][0];
		$this->monthlyLimitMax = (int) $httpHeaders[$monthlyLimitMaxKey][0];
	}

	private function resolveHeaderKey(array $httpHeaders, string $expectedHeader): ?string
	{
		if (array_key_exists($expectedHeader, $httpHeaders)) {
			return $expectedHeader;
		}

		$expectedHeaderLower = strtolower($expectedHeader);
		foreach ($httpHeaders as $header => $values) {
			if (strtolower($header) === $expectedHeaderLower) {
				return $header;
			}
		}

		return null;
	}

	public function getDailyLimitCurrent(): int
	{
		return $this->dailyLimitCurrent;
	}

	public function getDailyLimitMax(): int
	{
		return $this->dailyLimitMax;
	}

	public function getMonthlyLimitCurrent(): int
	{
		return $this->monthlyLimitCurrent;
	}

	public function getMonthlyLimitMax(): int
	{
		return $this->monthlyLimitMax;
	}

}
