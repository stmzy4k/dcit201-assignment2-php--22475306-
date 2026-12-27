<?php
#Richmond Azuntaaba
##22475306
#Question 2

declare(strict_types=1);

abstract class Vehicle
{
    public function __construct(
        protected string $registrationNumber,
        protected int $capacity,
        protected float $baseFarePerKm,
    ){
        if (trim($registrationNumber) === '') {
            throw new InvalidArgumentException('Registration Number cannot be empty.');

        }
        if ($capacity <= 0) {
            throw new InvalidArgumentException('Capacity must be greater than zero.');
        }
        if ($baseFarePerKm < 0.0) {
            throw new InvalidArgumentException('Base fare per km cannot be negative.');

        }

    }

    public function getRegistrationNumber(): string
    {
        return $this->getRegistrationNumber;
    }

    public function getCapacity(): int
    {
        return $this->capacity;
    }

    public function getBaseFarePerKm(): float 
    {
        return $this->getBaseFarePerKm;
    }

    abstract public function calculateFare(float $distanceKm): float;

    public function summary(float $distanceKm): string 
    {
        $fare = number_format($this->calculateFare($distanceKm), 2, '.', '');
        return sprintf(
            'Reg: %s | Capacity: %d | %.0f km Fare: GHS %s', 
            $this->RegistrationNumber,
            $this->capacity,
            $distanceKm,
            $fare
        );
    }

}