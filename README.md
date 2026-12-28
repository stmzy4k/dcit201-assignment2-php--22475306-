DCIT 201 Assignment 2:
Object Oriented Programming in Php

Name: Richmond Azuntaaba Awinibuno
Student ID: 22475306
Public Repository link: https://github.com/stmzy4k/dcit201-assignment2-php--22475306-

#How to compile and run 
PHP is an interpreted language rather than a compiled binary, so verification uses `php -l` for syntax linting and the `php` CLI to run each test harness.

Q1 - Encapsulation
```powershell
cd q1-encapsulation
Get-ChildItem *.php | ForEach-Object { php -l $_.Name }
php wallet_test.php

OUTPUT

After deposit -> Balance: GHS 750.00
After withdrawal -> Balance: GHS 400.00 | Remaining daily limit: GHS 650.00
PIN check passed: Invalid MoMo PIN.
Freeze check passed: Wallet is frozen.

Q2 - Inheritance
cd q2-inheritance
Get-ChildItem *.php | ForEach-Object { php -l $_.Name }
php VehicleTest.php

OUTPUT

=== Fleet Fare Summary (20 km) ===
Reg: GR-1234-24 | Capacity: 15 | Route: Circle - Madina | 20 km Fare: GHS 19.00
Reg: GW-4512-23 | Capacity: 4 | A/C: Yes | 20 km Fare: GHS 55.20
Reg: GT-8821-22 | Capacity: 45 | Company: STC | 20 km Fare: GHS 55.00
Reg: GR-9901-24 | Capacity: 36 | Company: VIP Jeoun | Wi-Fi: Yes | 20 km Fare: GHS 97.75

=== Guardrail Checks ===
PASS ({label}): Registration Number cannot be empty.
PASS ({label}): Capacity must be greater than zero.
PASS ({label}): Distance cannot be negative.

Q3 - Polymorphism

cd q3-polymorphism
Get-ChildItem *.php | ForEach-Object { php -l $_.Name }
php PayrollTest.php

OUTPUT
=== Staff Payroll ===
STF-001 | Ama Mensah | Salaried | GHS 3500.00
STF-002 | Kwame Boateng | Hourly | GHS 4562.50
STF-003 | Akua Serwaa | Commission | GHS 3200.00
STF-004 | Kofi Owusu | Intern | GHS 1200.00

Total Payroll: GHS 12462.50
Akua Serwaa 10% Bonus: GHS 320.00
Akua Serwaa 15% Bonus: GHS 480.00

=== Describe ===
Ama Mensah is on fixed amount.
Kwame Boateng worked 175.0 hours.
Akua Serwaa made GHS 15000.00 in sales.
Kofi Owusu is on fixed amount.

Q4- Abstraction

cd q4-abstraction
Get-ChildItem *.php | ForEach-Object { php -l $_.Name }
php PaymentTest.php

OUTPUT

=== Settlement Receipts (GHS 250) ===
Paid GHS 252.50 (base 250.00) via MoMo (MTN) to 0200012345 | [MoMo (MTN)] Ref: MOMO-223-01
Paid GHS 256.25 (base 250.00) via Card (*4821) | [Card (*4821)] Ref: CARD-223-02
Paid GHS 250.00 (base 250.00) via Cash (Teller: Desk 2) | [Cash] Ref: CASH-223-03

=== Guardrail Checks ===
PASS: Card last four digits must be numeric character.


"In Your README" answers

Q1-Encapsulation Private fields (balance, pin, daily  limit, etc.) are guarded behind validation, PIN checks, and freeze/limit rules so external code cannot corrupt wallet state.

Q2-Inheritance Vehicle holds shared vehicle attributes and defaults, while Trotro, Taxi, IntercityBus, and VipBus extend it and override fare/summary logic using parent::.

Q3-Polymorphism Payroll processes heterogeneous Employee subclasses through overridden pay and description methods without branching on concrete types.

Q4-Abstraction PaymentMethod, Payable, and Auditable define the payment and auditing contract while hiding channel-specific fee calculation and formatting details inside each subclass.

AI Usage
AI tools were used to explain OOP concepts, debug syntax/runtime errors, and structure documentation and verification steps. All submitted PHP implementations were linted, tested, and verified locally.

