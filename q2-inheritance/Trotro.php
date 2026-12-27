<?php

#Richmond Azuntaaba
##22475306
#Question 2

declare(strict_types=1);

final class Trotro extends Vehicle
{
    public  function __construct(
        string $registrationNumber,
        int $capacity,
        private string $route,
        float $baseFarePerKm = 0.95,
    ) {
        parent::__construct($registrationNumber, $capacity, $baseFarePerKm);
    }

    public function getRoute(): string 
    {
        return $this->route;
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
            'Reg: %s | Capacity: %d | Route: %s | %.0f km Fare: GHS %s', 
            $this->registrationNumber,
            $this->capacity,
            $this->route,
            $distanceKm,
            $fare 
        );

    }
}