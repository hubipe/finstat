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
        $httpHeaders = array_change_key_case($httpHeaders, CASE_LOWER);

        if (!array_key_exists('finstat-daily-limit-current', $httpHeaders)
            || !array_key_exists('finstat-daily-limit-max', $httpHeaders)
            || !array_key_exists('finstat-monthly-limit-current', $httpHeaders)
            || !array_key_exists('finstat-monthly-limit-max', $httpHeaders)) {
            throw new ParserException('FinStat response is missing limit headers.');
        }

        $this->dailyLimitCurrent = (int) $httpHeaders['finstat-daily-limit-current'][0];
        $this->dailyLimitMax = (int) $httpHeaders['finstat-daily-limit-max'][0];
        $this->monthlyLimitCurrent = (int) $httpHeaders['finstat-monthly-limit-current'][0];
        $this->monthlyLimitMax = (int) $httpHeaders['finstat-monthly-limit-max'][0];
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
