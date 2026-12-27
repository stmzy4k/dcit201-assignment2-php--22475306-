<?php

#Richmond Azuntaaba
##22475306
#Question 3

declare(strict_types=1);

final class CommissionEmployee extends Employee
{
    public function __construct(
        string $staffId,
        string $name,
        private float $basePay,
        private float $salesAmount,
        private float $commissionRate
    ) {
        parent::__construct($staffId, $name);
        if ($basePay < 0.0 || $salesAmount < 0.0 || $commissionRate < 0.0) {
            throw new InvalidArgumentException('Pay, sales, and rate cannot be negative.');
        }
    }

    public function payType(): string 
    {
        return 'Commission';
    }
    public function calculatePay(): float 
    {
        return $this->basePay + ($this->salesAmount * $this->commissionRate);

    }

    public function bonus(float $rate): float 
    {
        return $this->calculatePay() * $rate;
    }
    public function describe(): string 
    {
        $sales = number_format($this->salesAmount, 2, '.', '');
        return "{$this->name} made GHS {$sales} in sales.";
    }
}