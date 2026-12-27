<?php

#Richmond Azuntaaba
##22475306
#Question 3

declare(strict_types=1);

final class Payroll
{
    /**@var list<Employee> */
    private array $employees = [];

    public function addEmployee(Employee $employee): void 
    {
        $this->employees[] = $employee;
    }

    public function totalPayroll(): float 
    {
        $total = 0.0;
        foreach ($this->employees as $employee) {
            $total += $employee->calculatePay();
        }
        return $total;
    }

    public function printReport(): void 
    {
        echo "=== Staff Payroll ===" . PHP_EOL;
        foreach ($this->employees as $employee) {
            echo sprintf(
                "%s | %s | %s | GHS %.2f" . PHP_EOL,
                $employee->getStaffId(),
                $employee->getName(),
                $employee->payType(),
                $employee->calculatePay()
            );
        }
        echo PHP_EOL . sprintf("Total Payroll: GHS %.2f", $this->totalPayroll()) . PHP_EOL;

    }

    public function printDescriptions(): void 
    {
        echo PHP_EOL . "=== Describe ===" . PHP_EOL;
        foreach ($this->employees as $employee) {
            echo $employee->describe() . PHP_EOL;
        }
    }
}