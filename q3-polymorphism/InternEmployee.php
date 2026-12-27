<?php

#Richmond Azuntaaba
##22475306
#Question 3

declare(strict_types=1);

final class InternEmployee extends Employee
{
    public function __construct(
        string $staffId,
        string $name,
        private float $stipend,
    ) {
        parent::__construct($staffId, $name);
        if ($stipend < 0.0) {
            throw new InvalidArgumentException('Stipend cannot be negative.');

        }
    }

    public function payType(): string 
    {
        return 'Intern';
    }

    public function calculatePay(): float 
    {
        return $this->stipend;
    }

    public function describe(): string 
    {
        return "{$this->name} is on fixed amount.";
    }
}