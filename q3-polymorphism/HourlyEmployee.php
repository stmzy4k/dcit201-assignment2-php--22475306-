<?php

#Richmond Azuntaaba
##22475306
#Question 3

declare(strict_types=1);

final class HourlyEmployee extends Employee
{
     public function __construct(
        string $staffId, 
        string $name,
        private float $hoursWorked,
        private float $hourlyRate,
     ) {
        parent::__construct($staffId, $name);
        if ($hoursWorked <0.0 || $hourlyRate < 0.0) {
            throw new InvalidArgumentException('Hours and rate cannot be negative.');

        }
     }

     public function payType(): string 
     {
        return 'Hourly';
     }
     public function calculatePay(): float 
     {
        $regularHours = min($this->hoursWorked, 160.0);
        $overtimeHours = max(0.0, $this->hoursWorked - 160.0);

        return ($regularHours * $this->hourlyRate) + ($overtimeHours * $this->hourlyRate * 1.5);

     }

     public function describe(): string 
     {
        return sprintf(
            '%s worked %.1f hours.', $this->name, $this->hoursWorked
        );
     }
}