<?php

#Richmond Azuntaaba
##22475306
#Question 2

declare(strict_types=1);

final class VipBus extends Vehicle
{
    public function __construct(
        string $registrationNumber,
        int $capacity, 
        private string $company,
        private bool $hasWifi = true,
        float $baseFarePerKm = 4.25,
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
    public function hasWifi(): bool 
    {
        return $this->hasWifi;
    }

    public function calculateFare(float $distanceKm): float 
    {
        if ($distanceKm < 0.0) {
            throw new InvalidArgumentException('Distance cannot be negative.');

        }

        $fare = $distanceKm * $this->baseFarePerKm;
        if ($this->hasWifi) {
            $fare *= 1.15;
        }

        return $fare;
    }

    public function summary(float $distanceKm): string 
    {
        $fare = number_format($this->calculateFare($distanceKm), 2, '.', '');
        $wifiLabel = $this->hasWifi ? 'Yes' : 'No';

        return sprintf(
            'Reg: %s | Capacity: %d | Company: %s | Wi-Fi: %s | %.0f km Fare: GHS %s',
            $this->registrationNumber,
            $this->capacity,
            $this->company,
            $wifiLabel,
            $distanceKm,
            $fare
        );
    }
}