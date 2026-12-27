<?php

#Richmond Azuntaaba
##22475306
#Question 3

declare(strict_types=1);

final class SalariedEmployee extends Employee
{
    public function __construct(
        string $staffId,
        string $name,
        private float $monthlySalary,
    ) {
        parent::__construct($staffId, $name);
        if ($monthlySalary < 0.0) {
            throw new InvalidArgumentException('Salary cannot be negative.');

        }
    }

    public function payType(): string 
    {
        return 'Salaried';
    }
    public function calculatePay(): float 
    {
        return $this->monthlySalary;
    }

    public function describe(): string 
    {
        return "{$this->name} is on fixed amount.";
        
    }
}