<?php

#Richmond Azuntaaba
##22475306
#Question 2

declare(strict_types=1);

final class Taxi extends Vehicle
{
    public function __construct(
        string $registrationNumber,
        int $capacity,
        private bool $hasAc,
        float $baseFarePerKm = 2.40,

    ) {
        parent::__construct($registrationNumber, $capacity, $baseFarePerKm);
    }

    public function hasAc(): bool 
    {
        return $this->hasAc;
    }

    public function calculateFare(float $distanceKm): float 
    {
        if ($distanceKm < 0.0) {
            throw new InvalidArgumentException('Distance cannot be negative.');
        }

        $fare = $distanceKm * $this->baseFarePerKm;
        if ($this->hasAc) {
            $fare *= 1.15;
        }
        return $fare;
    }

    public function summary(float $distanceKm): string 
    {
        $fare = number_format($this->calculateFare($distanceKm), 2, '.', '');
        $acLabel = $this->hasAc ? 'Yes' : 'No';

        return sprintf(
            'Reg: %s | Capacity: %d | A/C: %s | %.0f km Fare: GHS %s', 
            $this->registrationNumber,
            $this->capacity,
            $acLabel,
            $distanceKm,
            $fare
        );
    }
}