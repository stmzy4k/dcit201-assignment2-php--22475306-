<?php

#Richmond Azuntaaba 
##22475306
#Question 3

declare(strict_types=1);

require_once __DIR__ . '/Employee.php';
require_once __DIR__ . '/SalariedEmployee.php';
require_once __DIR__ . '/HourlyEmployee.php';
require_once __DIR__ . '/CommissionEmployee.php';
require_once __DIR__ . '/InternEmployee.php';
require_once __DIR__ . '/Payroll.php';

$Akua = new CommissionEmployee('STF-003', 'Akua Serwaa', 1700.0, 15000.0, 0.10);

$payroll = new Payroll();
$payroll->addEmployee(new SalariedEmployee('STF-001', 'Ama Mensah', 3500.0));
$payroll->addEmployee(new HourlyEmployee('STF-002', 'Kwame Boateng', 175.0, 25.0));
$payroll->addEmployee($Akua);
$payroll->addEmployee(new InternEmployee('STF-004', 'Kofi Owusu', 1200.0));

$payroll->printReport();
echo sprintf(
    "Akua Serwaa 10%% Bonus: GHS %.2f", $Akua->bonus(0.10)
) . PHP_EOL;
echo sprintf("Akua Serwaa 15%% Bonus: GHS %.2f", $Akua->bonus(0.15)) . PHP_EOL;

$payroll->printDescriptions();
