<?php

#Richmond Azuntaaba
##22475306
#Question 2


declare(strict_types=1);

require_once __DIR__ . '/Vehicle.php';
require_once __DIR__ . '/Trotro.php';
require_once __DIR__ . '/Taxi.php';
require_once __DIR__ . '/IntercityBus.php';
require_once __DIR__ . '/VipBus.php';

$distanceKm = 20.0;

/**@var list<Vehicle> $fleet */

$fleet = [
    new Trotro('GR-1234-24', 15, 'Circle - Madina'), 
    new Taxi('GW-4512-23', 4, true),
    new IntercityBus('GT-8821-22', 45, 'STC'),
    new VipBus('GR-9901-24', 36, 'VIP Jeoun', true),

];

echo "=== Fleet Fare Summary ({$distanceKm} km) ===" . PHP_EOL;
foreach ($fleet as $vehicle) {
    echo $vehicle->summary($distanceKm) . PHP_EOL;

}

echo PHP_EOL . "=== Guardrail Checks ===" . PHP_EOL;
$invalidCases = [
    'empty reg' => static fn() => new Trotro('   ', 15, 'Accra - Kasoa'), 
    'zero capacity' => static fn() => new Taxi('GW-1111-24', 0, false),
    'negative distance' => static fn() => $fleet[0]->calculateFare(-5.0),

];

foreach ($invalidCases as $label => $check) {
    try {
        $check();
        echo "FAIL ({$label}): expected exception" . PHP_EOL;

    } catch (InvalidArgumentException $e) {
        echo "PASS ({label}): {$e->getMessage()}" . PHP_EOL;
        
    }
}