<?php

#Richmond Azuntaaba
##22475306
#Question 2

declare(strict_types=1);

final class IntercityBus extends Vehicle
{
    public function __construct(
        string $registrationNumber,
        int $capacity, 
        private string $company,
        float $baseFarePerKm = 2.75,
    ) {
        parent::__construct($registrationNumber, $capacity, $baseFarePerKm);

        if (trim($company) === '') {
            throw new InvalidArgumentException('Company name cannot be empty.');

        }

    }

    public function getCompany(): string 
    {
        return $this->company;
    }

    public function calculateFare(float $distanceKm): float 
    {
        if ($distanceKm < 0.0) {
            throw new InvalidArgumentException('Distance cannot be negative.');

        }
        return $distanceKm * $this->baseFarePerKm;
    }

    public function summary(float $distanceKm): string 
    {
        $fare = number_format($this->calculateFare($distanceKm), 2, '.', '');

        return sprintf(
            'Reg: %s | Capacity: %d | Company: %s | %.0f km Fare: GHS %s',
            $this->registrationNumber,
            $this->capacity,
            $this->company,
            $distanceKm,
            $fare
        );
    }
}